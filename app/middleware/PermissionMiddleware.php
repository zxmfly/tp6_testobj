<?php

namespace app\middleware;

use think\Request;
use think\Response;
use think\facade\Session;
use think\facade\Log;
use app\BaseController;
use app\service\RedisService;
use app\model\User;
use app\model\Permission;

class PermissionMiddleware extends BaseController
{
    public function handle(Request $request, \Closure $next)
    {
        $userId = Session::get('user_id');
        
        if (empty($userId)) {
            return $this->error('请先登录', 401);
        }
        
        $currentSessionId = Session::getId();
        $storedSessionId = RedisService::getInstance()->get('user_session:' . $userId);
        
        if ($storedSessionId && $storedSessionId !== $currentSessionId) {
            return $this->error('账号在其他设备登录，请重新登录', 401);
        }
        
        $user = User::find($userId);
        if (!$user) {
            return $this->error('用户不存在', 401);
        }
        
        $routePath = $this->getRoutePath($request);
        
        if ($routePath) {
            if (!$this->checkPermission($user, $routePath)) {
                return $this->error('无权访问该资源', 403);
            }
        }
        
        $response = $next($request);
        
        if ($response instanceof Response && $response->getCode() == 200) {
            $data = json_decode($response->getContent(), true);
            if (isset($data['data']) && is_array($data['data'])) {
                $filteredData = $this->filterDataColumns($user, $routePath, $data['data']);
                $data['data'] = $filteredData;
                $response->content(json_encode($data));
            }
        }
        
        Session::save();
        
        return $response;
    }
    
    private function getRoutePath($request)
    {
        $path = $request->pathinfo();
        
        $path = ltrim($path, '/');
        
        if (strpos($path, 'admin/') === 0) {
            $path = substr($path, 6);
        }
        
        return $path;
    }
    
    private function checkPermission($user, $routePath)
    {
        $permissions = $user->getAllPermissions();
        
        // Debug: Log user ID and route path
        Log::info('Checking permission', [
            'user_id' => $user->id,
            'route_path' => $routePath,
            'total_permissions' => count($permissions)
        ]);
        
        foreach ($permissions as $permission) {
            if ($permission->status != 1) {
                continue;
            }
            
            Log::info('Checking permission item', [
                'permission_code' => $permission->code,
                'permission_type' => $permission->type,
                'permission_status' => $permission->status
            ]);
            
            if ($permission->type == 'menu' && $this->matchRoute($permission->code, $routePath)) {
                Log::info('Permission granted via menu', ['code' => $permission->code]);
                return true;
            }
            
            if ($permission->type == 'button' && $this->matchRoute($permission->code, $routePath)) {
                Log::info('Permission granted via button', ['code' => $permission->code]);
                return true;
            }
        }
        
        Log::info('Permission denied', ['route_path' => $routePath]);
        return false;
    }
    
    private function matchRoute($permissionCode, $routePath)
    {
        $permissionCode = rtrim($permissionCode, '/');
        $routePath = rtrim($routePath, '/');
        
        if ($permissionCode == $routePath) {
            return true;
        }
        
        $permissionParts = explode('/', $permissionCode);
        $routeParts = explode('/', $routePath);
        
        if (count($permissionParts) != count($routeParts)) {
            return false;
        }
        
        foreach ($permissionParts as $index => $part) {
            if ($part != $routeParts[$index]) {
                return false;
            }
        }
        
        return true;
    }
    
    private function filterDataColumns($user, $routePath, $data)
    {
        $permissions = $user->getAllPermissions();
        $allowedColumns = null;
        
        $routeBase = $routePath;
        if (strpos($routePath, '/') !== false) {
            $parts = explode('/', $routePath);
            if (count($parts) >= 2) {
                $routeBase = $parts[0] . '/' . $parts[1];
            }
        }
        
        foreach ($permissions as $permission) {
            if ($permission->type == 'data') {
                $permissionBase = $permission->code;
                if (strpos($permission->code, '/') !== false) {
                    $parts = explode('/', $permission->code);
                    if (count($parts) >= 2) {
                        $permissionBase = $parts[0] . '/' . $parts[1];
                    }
                }
                
                if ($permissionBase == $routeBase || $permission->code == $routePath) {
                    if (!empty($permission->data_columns) && is_array($permission->data_columns)) {
                        if ($allowedColumns === null) {
                            $allowedColumns = $permission->data_columns;
                        } else {
                            $allowedColumns = array_merge($allowedColumns, $permission->data_columns);
                        }
                    }
                }
            }
        }
        
        if ($allowedColumns === null) {
            return $data;
        }
        
        $allowedColumns = array_unique($allowedColumns);
        
        if (isset($data['list']) && is_array($data['list'])) {
            foreach ($data['list'] as &$item) {
                if (is_array($item)) {
                    $item = $this->filterItem($item, $allowedColumns);
                }
            }
        }
        
        if (isset($data['data']) && is_array($data['data'])) {
            foreach ($data['data'] as &$item) {
                if (is_array($item)) {
                    $item = $this->filterItem($item, $allowedColumns);
                }
            }
        }
        
        return $data;
    }
    
    private function filterItem($item, $allowedColumns)
    {
        $filtered = [];
        foreach ($item as $key => $value) {
            if (in_array($key, $allowedColumns)) {
                $filtered[$key] = $value;
            }
        }
        return $filtered;
    }
}

<?php

namespace app\middleware;

use think\Request;
use think\facade\Session;
use app\service\RedisService;

class AuthMiddleware
{
    public function handle(Request $request, \Closure $next)
    {
        $userId = Session::get('user_id');
        
        if (empty($userId)) {
            return json([
                'code' => 401,
                'message' => '请先登录',
                'data' => []
            ]);
        }
        
        $currentSessionId = Session::getId();
        $storedSessionId = RedisService::getInstance()->get('user_session:' . $userId);
        
        if ($storedSessionId && $storedSessionId !== $currentSessionId) {
            return json([
                'code' => 401,
                'message' => '账号在其他设备登录，请重新登录',
                'data' => []
            ]);
        }
        
        $response = $next($request);
        
        Session::save();
        
        return $response;
    }
}

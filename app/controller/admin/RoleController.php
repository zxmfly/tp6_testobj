<?php

namespace app\controller\admin;

use app\BaseController;
use think\Request;
use app\model\Role;

class RoleController extends BaseController
{
    public function index(Request $request)
    {
        $pid = $request->param('pid', null);
        $keyword = $request->param('keyword', '');
        $status = $request->param('status', null);
        
        $query = Role::where('status', '<>', -1);
        
        if ($pid !== null) {
            $query->where('pid', $pid);
        }
        
        if (!empty($keyword)) {
            $query->whereLike('name', '%' . $keyword . '%');
        }
        
        if ($status !== null) {
            $query->where('status', $status);
        }
        
        $list = $query->order('id', 'asc')->select();
        
        $tree = $this->buildTree($list->toArray());
        
        return $this->success($tree, '获取成功');
    }
    
    public function add(Request $request)
    {
        $pid = $request->param('pid', 0);
        $name = $request->param('name', '');
        $code = $request->param('code', '');
        $description = $request->param('description', '');
        $status = $request->param('status', 1);
        
        if (empty($name)) {
            return $this->error('角色名称不能为空');
        }
        
        if (empty($code)) {
            return $this->error('角色代码不能为空');
        }
        
        $exists = Role::where('code', $code)->find();
        if ($exists) {
            return $this->error('角色代码已存在');
        }
        
        if ($pid > 0) {
            $parent = Role::find($pid);
            if (!$parent) {
                return $this->error('父角色不存在');
            }
        }
        
        $role = new Role();
        $role->pid = $pid;
        $role->name = $name;
        $role->code = $code;
        $role->description = $description;
        $role->status = $status;
        
        $result = $role->save();
        
        if ($result) {
            return $this->success($role->toArray(), '添加成功');
        } else {
            return $this->error('添加失败', 500);
        }
    }
    
    public function edit(Request $request)
    {
        $id = $request->param('id', 0);
        $pid = $request->param('pid', null);
        $name = $request->param('name', '');
        $code = $request->param('code', '');
        $description = $request->param('description', '');
        $status = $request->param('status', null);
        
        if (empty($id)) {
            return $this->error('角色ID不能为空');
        }
        
        if (empty($name)) {
            return $this->error('角色名称不能为空');
        }
        
        if (empty($code)) {
            return $this->error('角色代码不能为空');
        }
        
        $role = Role::find($id);
        if (!$role) {
            return $this->error('角色不存在', 404);
        }
        
        $exists = Role::where('code', $code)->where('id', '<>', $id)->find();
        if ($exists) {
            return $this->error('角色代码已存在');
        }
        
        if ($pid !== null) {
            if ($pid == $id) {
                return $this->error('不能将角色设置为自己的子角色');
            }
            
            if ($pid > 0) {
                $parent = Role::find($pid);
                if (!$parent) {
                    return $this->error('父角色不存在');
                }
                
                $hasChild = $this->hasChild($id, $pid);
                if ($hasChild) {
                    return $this->error('不能将角色设置为自己的子角色的子角色');
                }
            }
            
            $role->pid = $pid;
        }
        
        $role->name = $name;
        $role->code = $code;
        $role->description = $description;
        
        if ($status !== null) {
            $role->status = $status;
        }
        
        $result = $role->save();
        
        if ($result) {
            return $this->success($role->toArray(), '编辑成功');
        } else {
            return $this->error('编辑失败', 500);
        }
    }
    
    public function delete(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('角色ID不能为空');
        }
        
        $role = Role::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }
        
        $hasChildren = Role::where('pid', $id)->count();
        if ($hasChildren > 0) {
            return $this->error('该角色下有子角色，无法删除');
        }
        
        $hasUsers = $role->users()->count();
        if ($hasUsers > 0) {
            return $this->error('该角色下有用户，无法删除');
        }
        
        $result = $role->delete();
        
        if ($result) {
            return $this->success([], '删除成功');
        } else {
            return $this->error('删除失败', 500);
        }
    }
    
    public function permissions(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('角色ID不能为空');
        }
        
        $role = Role::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }
        
        try {
            $permissions = $role->permissions()->select();
            return $this->success($permissions->toArray(), '获取成功');
        } catch (\Exception $e) {
            return $this->error('获取权限失败: ' . $e->getMessage(), 500);
        }
    }
    
    public function assignPermissions(Request $request)
    {
        $id = $request->param('id', 0);
        $permissionIds = $request->param('permission_ids', []);
        
        if (empty($id)) {
            return $this->error('角色ID不能为空');
        }
        
        $role = Role::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }
        
        if (!is_array($permissionIds)) {
            $permissionIds = [];
        }
        
        $role->permissions()->detach();
        if (!empty($permissionIds)) {
            $role->permissions()->attach($permissionIds);
        }
        
        return $this->success([], '分配成功');
    }
    
    public function allPermissions(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('角色ID不能为空');
        }
        
        $role = Role::find($id);
        if (!$role) {
            return $this->error('角色不存在');
        }
        
        try {
            $permissions = $role->getAllPermissions();
            $permissionArray = [];
            foreach ($permissions as $permission) {
                $permissionArray[] = $permission->toArray();
            }
            return $this->success($permissionArray, '获取成功');
        } catch (\Exception $e) {
            return $this->error('获取权限失败: ' . $e->getMessage(), 500);
        }
    }
    
    private function buildTree($list, $pid = 0)
    {
        $tree = [];
        foreach ($list as $item) {
            if ($item['pid'] == $pid) {
                $children = $this->buildTree($list, $item['id']);
                if (!empty($children)) {
                    $item['children'] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }
    
    private function hasChild($id, $pid)
    {
        $children = Role::where('pid', $id)->select();
        foreach ($children as $child) {
            if ($child->id == $pid) {
                return true;
            }
            if ($this->hasChild($child->id, $pid)) {
                return true;
            }
        }
        return false;
    }
}

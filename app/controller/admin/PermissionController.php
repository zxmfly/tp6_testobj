<?php

namespace app\controller\admin;

use app\BaseController;
use think\Request;
use app\model\Permission;

class PermissionController extends BaseController
{
    public function index(Request $request)
    {
        $type = $request->param('type', '');
        $keyword = $request->param('keyword', '');
        $menuId = $request->param('menu_id', null);
        $status = $request->param('status', null);
        
        $query = Permission::where('status', '<>', -1);
        
        if (!empty($type)) {
            $query->where('type', $type);
        }
        
        if (!empty($keyword)) {
            $query->whereLike('name', '%' . $keyword . '%');
        }
        
        if ($menuId !== null) {
            $query->where('menu_id', $menuId);
        }
        
        if ($status !== null) {
            $query->where('status', $status);
        }
        
        $list = $query->order('id', 'asc')->select();
        
        return $this->success($list->toArray(), '获取成功');
    }
    
    public function add(Request $request)
    {
        $type = $request->param('type', '');
        $name = $request->param('name', '');
        $code = $request->param('code', '');
        $menuId = $request->param('menu_id', null);
        $dataColumns = $request->param('data_columns', '');
        $description = $request->param('description', '');
        $status = $request->param('status', 1);
        
        if (empty($type)) {
            return $this->error('权限类型不能为空');
        }
        
        if (!in_array($type, ['menu', 'button', 'data'])) {
            return $this->error('权限类型不正确');
        }
        
        if (empty($name)) {
            return $this->error('权限名称不能为空');
        }
        
        if (empty($code)) {
            return $this->error('权限代码不能为空');
        }
        
        $exists = Permission::where('code', $code)->find();
        if ($exists) {
            return $this->error('权限代码已存在');
        }
        
        $permission = new Permission();
        $permission->type = $type;
        $permission->name = $name;
        $permission->code = $code;
        $permission->menu_id = $menuId;
        
        if (!empty($dataColumns)) {
            $columns = explode(',', $dataColumns);
            $columns = array_map('trim', $columns);
            $columns = array_filter($columns);
            $columns = array_values($columns);
            $permission->data_columns = json_encode($columns);
        } else {
            $permission->data_columns = null;
        }
        
        $permission->description = $description;
        $permission->status = $status;
        
        $result = $permission->save();
        
        if ($result) {
            return $this->success($permission->toArray(), '添加成功');
        } else {
            return $this->error('添加失败', 500);
        }
    }
    
    public function edit(Request $request)
    {
        $id = $request->param('id', 0);
        $type = $request->param('type', '');
        $name = $request->param('name', '');
        $code = $request->param('code', '');
        $menuId = $request->param('menu_id', null);
        $dataColumns = $request->param('data_columns', '');
        $description = $request->param('description', '');
        $status = $request->param('status', null);
        
        if (empty($id)) {
            return $this->error('权限ID不能为空');
        }
        
        if (empty($name)) {
            return $this->error('权限名称不能为空');
        }
        
        if (empty($code)) {
            return $this->error('权限代码不能为空');
        }
        
        $permission = Permission::find($id);
        if (!$permission) {
            return $this->error('权限不存在', 404);
        }
        
        $exists = Permission::where('code', $code)->where('id', '<>', $id)->find();
        if ($exists) {
            return $this->error('权限代码已存在');
        }
        
        if (!empty($type)) {
            if (!in_array($type, ['menu', 'button', 'data'])) {
                return $this->error('权限类型不正确');
            }
            $permission->type = $type;
        }
        
        $permission->name = $name;
        $permission->code = $code;
        $permission->menu_id = $menuId;
        
        if (!empty($dataColumns)) {
            $columns = explode(',', $dataColumns);
            $columns = array_map('trim', $columns);
            $columns = array_filter($columns);
            $columns = array_values($columns);
            $permission->data_columns = json_encode($columns);
        } else {
            $permission->data_columns = null;
        }
        
        $permission->description = $description;
        
        if ($status !== null) {
            $permission->status = $status;
        }
        
        $result = $permission->save();
        
        if ($result) {
            return $this->success($permission->toArray(), '编辑成功');
        } else {
            return $this->error('编辑失败', 500);
        }
    }
    
    public function delete(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('权限ID不能为空');
        }
        
        $permission = Permission::find($id);
        if (!$permission) {
            return $this->error('权限不存在');
        }
        
        $hasRoles = $permission->roles()->count();
        if ($hasRoles > 0) {
            return $this->error('该权限已分配给角色，无法删除');
        }
        
        $result = $permission->delete();
        
        if ($result) {
            return $this->success([], '删除成功');
        } else {
            return $this->error('删除失败', 500);
        }
    }
    
    public function roles(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('权限ID不能为空');
        }
        
        $permission = Permission::find($id);
        if (!$permission) {
            return $this->error('权限不存在');
        }
        
        $roles = $permission->roles()->select();
        
        return $this->success($roles->toArray(), '获取成功');
    }
}

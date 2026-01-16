<?php

namespace app\controller\admin;

use app\BaseController;
use think\Request;
use app\model\User;

class UserController extends BaseController
{
    public function index(Request $request)
    {
        $keyword = $request->param('keyword', '');
        $status = $request->param('status', null);
        $page = $request->param('page', 1);
        $pageSize = $request->param('page_size', 10);
        
        $query = User::where('status', '<>', -1);
        
        if (!empty($keyword)) {
            $query->where(function($q) use ($keyword) {
                $q->whereLike('username', '%' . $keyword . '%')
                  ->whereOrLike('nickname', '%' . $keyword . '%')
                  ->whereOrLike('email', '%' . $keyword . '%')
                  ->whereOrLike('phone', '%' . $keyword . '%');
            });
        }
        
        if ($status !== null) {
            $query->where('status', $status);
        }
        
        $list = $query->order('id', 'desc')
                      ->paginate([
                          'list_rows' => $pageSize,
                          'page' => $page
                      ]);
        
        return $this->success($list->toArray(), '获取成功');
    }
    
    public function add(Request $request)
    {
        $username = $request->param('username', '');
        $password = $request->param('password', '');
        $nickname = $request->param('nickname', '');
        $email = $request->param('email', '');
        $phone = $request->param('phone', '');
        $status = $request->param('status', 1);
        
        if (empty($username)) {
            return $this->error('用户名不能为空');
        }
        
        if (empty($password)) {
            return $this->error('密码不能为空');
        }
        
        if (strlen($password) < 6) {
            return $this->error('密码长度不能少于6位');
        }
        
        $exists = User::where('username', $username)->find();
        if ($exists) {
            return $this->error('用户名已存在');
        }
        
        if (!empty($email)) {
            $emailExists = User::where('email', $email)->find();
            if ($emailExists) {
                return $this->error('邮箱已存在');
            }
        }
        
        if (!empty($phone)) {
            $phoneExists = User::where('phone', $phone)->find();
            if ($phoneExists) {
                return $this->error('手机号已存在');
            }
        }
        
        $user = new User();
        $user->username = $username;
        $user->password = password_hash($password, PASSWORD_DEFAULT);
        $user->nickname = $nickname;
        $user->email = $email;
        $user->phone = $phone;
        $user->status = $status;
        
        $result = $user->save();
        
        if ($result) {
            return $this->success($user->toArray(), '添加成功');
        } else {
            return $this->error('添加失败', 500);
        }
    }
    
    public function edit(Request $request)
    {
        $id = $request->param('id', 0);
        $password = $request->param('password', '');
        $nickname = $request->param('nickname', '');
        $email = $request->param('email', '');
        $phone = $request->param('phone', '');
        $status = $request->param('status', null);
        
        if (empty($id)) {
            return $this->error('用户ID不能为空');
        }
        
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在', 404);
        }
        
        if (!empty($password)) {
            if (strlen($password) < 6) {
                return $this->error('密码长度不能少于6位');
            }
            $user->password = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $user->nickname = $nickname;
        $user->email = $email;
        $user->phone = $phone;
        
        if ($status !== null) {
            $user->status = $status;
        }
        
        $result = $user->save();
        
        if ($result) {
            return $this->success($user->toArray(), '编辑成功');
        } else {
            return $this->error('编辑失败', 500);
        }
    }
    
    public function delete(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('用户ID不能为空');
        }
        
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        $result = $user->delete();
        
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
            return $this->error('用户ID不能为空');
        }
        
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        $roles = $user->roles()->select();
        
        return $this->success($roles->toArray(), '获取成功');
    }
    
    public function assignRoles(Request $request)
    {
        $id = $request->param('id', 0);
        $roleIds = $request->param('role_ids', []);
        
        if (empty($id)) {
            return $this->error('用户ID不能为空');
        }
        
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        if (!is_array($roleIds)) {
            $roleIds = [];
        }
        
        $user->roles()->detach();
        if (!empty($roleIds)) {
            $user->roles()->attach($roleIds);
        }
        
        return $this->success([], '分配成功');
    }
    
    public function permissions(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('用户ID不能为空');
        }
        
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        try {
            $permissions = $user->getAllPermissions();
            $permissionArray = [];
            foreach ($permissions as $permission) {
                $permissionArray[] = $permission->toArray();
            }
            return $this->success($permissionArray, '获取成功');
        } catch (\Exception $e) {
            return $this->error('获取权限失败: ' . $e->getMessage(), 500);
        }
    }
}

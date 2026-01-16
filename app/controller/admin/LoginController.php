<?php

namespace app\controller\admin;

use app\BaseController;
use think\Request;
use think\facade\Session;
use app\service\RedisService;
use app\model\User;

class LoginController extends BaseController
{
    public function login(Request $request)
    {
        $username = $request->param('username', '');
        $password = $request->param('password', '');
        
        if (empty($username)) {
            return $this->error('用户名不能为空');
        }
        
        if (empty($password)) {
            return $this->error('密码不能为空');
        }
        
        $user = User::where('username', $username)->find();
        
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        if (!password_verify($password, $user->password)) {
            return $this->error('密码错误');
        }
        
        if ($user->status != 1) {
            return $this->error('账号已被禁用');
        }
        
        $sessionId = Session::getId();
        
        RedisService::getInstance()->set('user_session:' . $user->id, $sessionId, 1440);
        
        Session::set('user_id', $user->id);
        Session::set('username', $user->username);
        
        Session::save();
        
        return $this->success([
            'user_id' => $user->id,
            'username' => $user->username,
            'nickname' => $user->nickname
        ], '登录成功');
    }
    
    public function logout()
    {
        $userId = Session::get('user_id');
        
        if ($userId) {
            RedisService::getInstance()->delete('user_session:' . $userId);
        }
        
        Session::delete('user_id');
        Session::delete('username');
        
        return $this->success([], '退出成功');
    }
    
    public function info()
    {
        $userId = Session::get('user_id');
        
        if (empty($userId)) {
            return $this->error('未登录', 401);
        }
        
        $user = User::find($userId);
        
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        return $this->success([
            'user_id' => $user->id,
            'username' => $user->username,
            'nickname' => $user->nickname,
            'status' => $user->status
        ], '获取成功');
    }
}

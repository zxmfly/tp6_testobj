<?php

namespace app\controller\api;

use think\Request;
use app\BaseController;
use app\service\JwtService;
use app\model\User;

class AuthController extends BaseController
{
    public function login(Request $request)
    {
        $username = $request->param('username', '');
        $password = $request->param('password', '');

        if (empty($username) || empty($password)) {
            return $this->error('用户名和密码不能为空');
        }

        $user = User::where('username', $username)->find();
        if (!$user) {
            return $this->error('用户名或密码错误', 401);
        }

        if (!password_verify($password, $user->password)) {
            return $this->error('用户名或密码错误', 401);
        }

        if ($user->status != 1) {
            return $this->error('用户已被禁用', 403);
        }

        $token = JwtService::generateToken($user->id, $user->username);
        $refreshToken = JwtService::generateRefreshToken($user->id);
        $expiresIn = JwtService::getTokenExpireTime();

        return $this->success([
            'token' => $token,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => $expiresIn,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'nickname' => $user->nickname,
                'email' => $user->email,
                'phone' => $user->phone
            ]
        ], '登录成功');
    }

    public function refreshToken(Request $request)
    {
        $refreshToken = $request->param('refresh_token', '');

        if (empty($refreshToken)) {
            return $this->error('刷新令牌不能为空');
        }

        $result = JwtService::refreshToken($refreshToken);

        if (isset($result['error'])) {
            return $this->error($result['message'], 401);
        }

        return $this->success($result, '刷新成功');
    }

    public function logout(Request $request)
    {
        return $this->success([], '退出成功');
    }

    public function me(Request $request)
    {
        $userId = $request->userId ?? null;
        if (!$userId) {
            return $this->error('未认证', 401);
        }

        $user = User::find($userId);
        if (!$user) {
            return $this->error('用户不存在', 404);
        }

        return $this->success([
            'id' => $user->id,
            'username' => $user->username,
            'nickname' => $user->nickname,
            'email' => $user->email,
            'phone' => $user->phone,
            'status' => $user->status
        ], '获取成功');
    }
}

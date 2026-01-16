<?php

namespace app\middleware;

use think\Request;
use app\BaseController;
use app\service\JwtService;

class ApiAuthMiddleware extends BaseController
{
    public function handle(Request $request, \Closure $next)
    {
        $authorization = $request->header('Authorization');
        
        if (empty($authorization)) {
            return $this->error('未提供认证令牌', 401);
        }

        if (!preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)) {
            return $this->error('认证令牌格式错误', 401);
        }

        $token = $matches[1];
        $decoded = JwtService::verifyToken($token);

        if (isset($decoded['error'])) {
            if ($decoded['error'] === 'token_expired') {
                return $this->error('Token已过期，请刷新令牌', 401);
            }
            return $this->error($decoded['message'], 401);
        }

        $userId = $decoded['user_id'] ?? null;
        if (!$userId) {
            return $this->error('无效的令牌', 401);
        }

        $user = \app\model\User::find($userId);
        if (!$user) {
            return $this->error('用户不存在', 401);
        }

        if ($user->status != 1) {
            return $this->error('用户已被禁用', 403);
        }

        $request->userId = $userId;
        $request->userInfo = $user->toArray();

        return $next($request);
    }
}

<?php

namespace app\controller\api;

use think\Request;
use app\BaseController;
use app\model\User;

class UserController extends BaseController
{
    public function index(Request $request)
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
            'status' => $user->status,
            'create_time' => $user->create_time,
            'update_time' => $user->update_time
        ], '获取成功');
    }

    public function update(Request $request)
    {
        $userId = $request->userId ?? null;
        if (!$userId) {
            return $this->error('未认证', 401);
        }

        $user = User::find($userId);
        if (!$user) {
            return $this->error('用户不存在', 404);
        }

        $nickname = $request->param('nickname', '');
        $email = $request->param('email', '');
        $phone = $request->param('phone', '');

        if (!empty($nickname)) {
            $user->nickname = $nickname;
        }

        if (!empty($email)) {
            $emailExists = User::where('email', $email)->where('id', '<>', $userId)->find();
            if ($emailExists) {
                return $this->error('邮箱已被使用');
            }
            $user->email = $email;
        }

        if (!empty($phone)) {
            $phoneExists = User::where('phone', $phone)->where('id', '<>', $userId)->find();
            if ($phoneExists) {
                return $this->error('手机号已被使用');
            }
            $user->phone = $phone;
        }

        $result = $user->save();

        if ($result) {
            return $this->success([
                'id' => $user->id,
                'username' => $user->username,
                'nickname' => $user->nickname,
                'email' => $user->email,
                'phone' => $user->phone,
                'status' => $user->status
            ], '更新成功');
        } else {
            return $this->error('更新失败', 500);
        }
    }

    public function changePassword(Request $request)
    {
        $userId = $request->userId ?? null;
        if (!$userId) {
            return $this->error('未认证', 401);
        }

        $oldPassword = $request->param('old_password', '');
        $newPassword = $request->param('new_password', '');

        if (empty($oldPassword) || empty($newPassword)) {
            return $this->error('旧密码和新密码不能为空');
        }

        if (strlen($newPassword) < 6) {
            return $this->error('新密码长度不能少于6位');
        }

        $user = User::find($userId);
        if (!$user) {
            return $this->error('用户不存在', 404);
        }

        if (!password_verify($oldPassword, $user->password)) {
            return $this->error('旧密码错误');
        }

        $user->password = password_hash($newPassword, PASSWORD_DEFAULT);
        $result = $user->save();

        if ($result) {
            return $this->success([], '密码修改成功');
        } else {
            return $this->error('密码修改失败', 500);
        }
    }
}

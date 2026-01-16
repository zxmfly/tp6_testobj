<?php

namespace app\service;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Config;

class JwtService
{
    private static $key = 'sdfsd-dfd-xcv3-dfg4cdsv24-vwdf23v';
    private static $algorithm = 'HS256';
    private static $tokenExpire = 604800;
    private static $refreshExpire = 1209600;

    public static function generateToken($userId, $username)
    {
        $now = time();
        $payload = [
            'iss' => 'testobj-api',
            'aud' => 'testobj-client',
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + self::$tokenExpire,
            'data' => [
                'user_id' => $userId,
                'username' => $username
            ]
        ];

        return JWT::encode($payload, self::$key, self::$algorithm);
    }

    public static function generateRefreshToken($userId)
    {
        $now = time();
        $payload = [
            'iss' => 'testobj-api',
            'aud' => 'testobj-client',
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + self::$refreshExpire,
            'type' => 'refresh',
            'data' => [
                'user_id' => $userId
            ]
        ];

        return JWT::encode($payload, self::$key, self::$algorithm);
    }

    public static function verifyToken($token)
    {
        try {
            $decoded = JWT::decode($token, new Key(self::$key, self::$algorithm));
            return (array)$decoded->data;
        } catch (\Firebase\JWT\ExpiredException $e) {
            return ['error' => 'token_expired', 'message' => 'Token已过期'];
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            return ['error' => 'token_invalid', 'message' => 'Token签名无效'];
        } catch (\Exception $e) {
            return ['error' => 'token_error', 'message' => 'Token验证失败'];
        }
    }

    public static function getUserIdFromToken($token)
    {
        $decoded = self::verifyToken($token);
        if (isset($decoded['error'])) {
            return null;
        }
        return $decoded['user_id'] ?? null;
    }

    public static function refreshToken($refreshToken)
    {
        $decoded = JWT::decode($refreshToken, new Key(self::$key, self::$algorithm));
        
        if (!isset($decoded->type) || $decoded->type !== 'refresh') {
            return ['error' => 'invalid_token_type', 'message' => '无效的刷新令牌'];
        }

        $userId = $decoded->data->user_id ?? null;
        if (!$userId) {
            return ['error' => 'invalid_user', 'message' => '无效的用户ID'];
        }

        $user = \app\model\User::find($userId);
        if (!$user) {
            return ['error' => 'user_not_found', 'message' => '用户不存在'];
        }

        $newToken = self::generateToken($userId, $user->username);
        $newRefreshToken = self::generateRefreshToken($userId);

        return [
            'token' => $newToken,
            'refresh_token' => $newRefreshToken,
            'expires_in' => self::$tokenExpire
        ];
    }

    public static function getTokenExpireTime()
    {
        return self::$tokenExpire;
    }
}

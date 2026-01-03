<?php

namespace App\Helpers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    public static function generateToken($admin)
    {
        $payload = [
            'iss' => 'laravel-admin-api',
            'sub' => $admin->id,
            'email' => $admin->email,
            'iat' => time(),
            'exp' => time() + env('JWT_TTL', 3600)
        ];

        return JWT::encode($payload, env('JWT_SECRET'), 'HS256');
    }

    public static function decodeToken($token)
    {
        return JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));
    }
}

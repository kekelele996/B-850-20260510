<?php

namespace App\Middleware;

use App\Utils\JWT;
use App\Utils\Response;

class AuthMiddleware
{
    /**
     * Convert object to array recursively
     */
    private static function toArray($data)
    {
        if (is_object($data)) {
            $data = (array) $data;
        }
        if (is_array($data)) {
            return array_map([self::class, 'toArray'], $data);
        }
        return $data;
    }

    public static function authenticate(): ?array
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authHeader)) {
            // Try to get from $_SERVER if getallheaders is not available
            if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
            } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
                $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
            }
        }

        if (empty($authHeader)) {
            return null;
        }

        if (!preg_match('/Bearer\s+(.+)/', $authHeader, $matches)) {
            return null;
        }

        $token = $matches[1];
        $payload = JWT::decode($token);

        if ($payload === null || !is_array($payload)) {
            return null;
        }

        // Extract 'data' if it exists, otherwise use the whole payload
        $userData = $payload['data'] ?? $payload;
        
        // Convert to array if it's still an object (nested stdClass)
        if (is_object($userData)) {
            $userData = self::toArray($userData);
        }
        
        // Ensure it's an array after conversion
        if (!is_array($userData)) {
            return null;
        }
        
        return $userData;
    }

    public static function requireAuth(): array
    {
        $user = self::authenticate();
        if ($user === null) {
            Response::error('未授权访问，请先登录', 401);
        }
        return $user;
    }
}

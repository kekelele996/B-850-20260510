<?php

namespace App\Utils;

use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;
use Exception;

class JWT
{
    private static string $secretKey = '';
    private static string $algorithm = 'HS256';

    public static function init(): void
    {
        self::$secretKey = getenv('JWT_SECRET') ?: 'default_secret_key_change_me';
    }

    public static function encode(array $payload): string
    {
        self::init();
        $payload['iat'] = time();
        $payload['exp'] = time() + (60 * 60 * 24); // 24 hours
        return FirebaseJWT::encode($payload, self::$secretKey, self::$algorithm);
    }

    /**
     * Recursively convert object to array
     */
    private static function objectToArray($obj)
    {
        if (is_object($obj)) {
            $obj = (array) $obj;
        }
        if (is_array($obj)) {
            return array_map([self::class, 'objectToArray'], $obj);
        }
        return $obj;
    }

    public static function decode(string $token): ?array
    {
        self::init();
        try {
            $decoded = FirebaseJWT::decode($token, new Key(self::$secretKey, self::$algorithm));
            // Convert stdClass to array recursively using json_encode/decode
            $array = json_decode(json_encode($decoded), true);
            // Ensure it's an array
            if (!is_array($array)) {
                // Fallback: use recursive object conversion
                $array = self::objectToArray($decoded);
            }
            return is_array($array) ? $array : null;
        } catch (Exception $e) {
            return null;
        }
    }
}

<?php

namespace App\Utils;

class Response
{
    public static function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function success($data = null, string $message = 'Success', int $statusCode = 200): void
    {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    public static function error(string $message, int $statusCode = 400, $errors = null): void
    {
        $response = [
            'success' => false,
            'error' => $message,
            'code' => $statusCode
        ];
        if ($errors !== null) {
            $response['details'] = $errors;
        }
        self::json($response, $statusCode);
    }

    public static function handle(callable $fn, string $errorPrefix = '', int $successCode = 200): void
    {
        try {
            $result = $fn();
            if (is_array($result) && isset($result['__response'])) {
                $custom = $result['__response'];
                self::success($custom['data'] ?? null, $custom['message'] ?? 'Success', $custom['code'] ?? 200);
                return;
            }
            self::success($result, 'Success', $successCode);
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            $code = $e->getCode() >= 400 && $e->getCode() < 600 ? (int) $e->getCode() : 500;
            self::error(($errorPrefix ? $errorPrefix . ': ' : '') . $msg, $code);
        }
    }

    public static function custom($data = null, string $message = 'Success', int $code = 200): array
    {
        return [
            '__response' => [
                'data' => $data,
                'message' => $message,
                'code' => $code,
            ],
        ];
    }
}

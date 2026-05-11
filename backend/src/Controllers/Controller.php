<?php

namespace App\Controllers;

use App\Utils\Response;

class Controller
{
    public function call(string $method, array $params = []): void
    {
        try {
            $result = call_user_func_array([$this, $method], $params);
            
            if ($result === null) {
                return;
            }
            
            if (is_array($result) && isset($result['__response'])) {
                Response::success(
                    $result['data'] ?? null,
                    $result['message'] ?? 'Success',
                    $result['status'] ?? 200
                );
            } else {
                Response::success($result);
            }
        } catch (\Exception $e) {
            Response::error($e->getMessage(), $e->getCode() ?: 500);
        }
    }

    protected function ok($data = null, string $message = 'Success', int $status = 200): array
    {
        return [
            '__response' => true,
            'data' => $data,
            'message' => $message,
            'status' => $status
        ];
    }

    protected function fail(string $message, int $code = 400): void
    {
        Response::error($message, $code);
    }

    protected function getInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}

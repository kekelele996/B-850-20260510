<?php

require __DIR__ . '/../vendor/autoload.php';

// 初始化 Eloquent ORM
use App\Config\Eloquent;
Eloquent::initialize();

// 设置错误处理
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 全局异常处理
set_exception_handler(function ($exception) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => '服务器内部错误',
        'error' => $exception->getMessage(),
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
    ], JSON_UNESCAPED_UNICODE);
    exit;
});

// 错误处理
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// 设置时区
date_default_timezone_set('Asia/Shanghai');

// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

use App\Controllers\Auth;
use App\Controllers\Messages;
use App\Utils\Response;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Simple Router
$auth = new Auth();
$messages = new Messages();

function dispatch($controller, string $method, array $params = []): void
{
    $controller->call($method, $params);
}

if ($method === 'POST' && $uri === '/api/auth/register') {
    dispatch($auth, 'register');
} elseif ($method === 'POST' && $uri === '/api/auth/login') {
    dispatch($auth, 'login');
} elseif ($method === 'GET' && $uri === '/api/auth/me') {
    dispatch($auth, 'me');
} elseif ($method === 'GET' && $uri === '/api/messages') {
    dispatch($messages, 'index');
} elseif ($method === 'POST' && $uri === '/api/messages') {
    dispatch($messages, 'store');
} elseif ($method === 'DELETE' && preg_match('/^\/api\/messages\/(\d+)$/', $uri, $matches)) {
    dispatch($messages, 'delete', [(int) $matches[1]]);
} else {
    Response::error('API Endpoint Not Found', 404);
}

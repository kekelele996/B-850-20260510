<?php

namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTMiddleware
{
  private $secret_key;

  public function __construct()
  {
    $this->secret_key = getenv('JWT_SECRET') ?: 'default_secret_key_change_me';
  }

  public function authenticate()
  {
    $headers = apache_request_headers();
    $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';

    if (!$authHeader) {
      // Try to get from $_SERVER if apache_request_headers is not appropriate for the SAPI
      if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
      } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
      }
    }

    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
      $jwt = $matches[1];
      try {
        $decoded = JWT::decode($jwt, new Key($this->secret_key, 'HS256'));
        return (array) $decoded->data;
      } catch (\Exception $e) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid token: ' . $e->getMessage()]);
        exit;
      }
    } else {
      http_response_code(401);
      echo json_encode(['error' => 'Authorization header missing or invalid']);
      exit;
    }
  }
}

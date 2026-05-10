<?php

namespace App\Controllers;

use App\Models\User;
use App\Middleware\AuthMiddleware;
use App\Utils\JWT;
use App\Utils\Response;

class Auth
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register(): void
    {
        Response::controller(function () {
            $data = json_decode(file_get_contents("php://input"), true);

            if (!isset($data['username']) || !isset($data['password'])) {
                Response::error('Username and password are required', 400);
            }

            $existingUser = $this->userModel->findByUsername($data['username']);
            if ($existingUser) {
                Response::error('Username already exists', 409);
            }

            $userId = $this->userModel->create($data);

            $payload = [
                'data' => [
                    'id' => $userId,
                    'username' => $data['username']
                ]
            ];

            $jwt = JWT::encode($payload);

            return [
                'token' => $jwt,
                'user' => [
                    'id' => $userId,
                    'username' => $data['username']
                ]
            ];
        }, 'Registration failed', 'User registered successfully');
    }

    public function login(): void
    {
        Response::controller(function () {
            $data = json_decode(file_get_contents("php://input"), true);

            if (!isset($data['username']) || !isset($data['password'])) {
                Response::error('Username and password are required', 400);
            }

            $user = $this->userModel->findByUsername($data['username']);
            if (!$user) {
                Response::error('Invalid credentials', 401);
            }

            if (!$this->userModel->verifyPassword($user, $data['password'])) {
                Response::error('Invalid credentials', 401);
            }

            $payload = [
                'data' => [
                    'id' => $user['id'],
                    'username' => $user['username']
                ]
            ];

            $jwt = JWT::encode($payload);

            return [
                'token' => $jwt,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username']
                ]
            ];
        }, 'Login failed', 'Login successful');
    }

    public function me(): void
    {
        Response::controller(function () {
            $userData = AuthMiddleware::requireAuth();
            return ['user' => $userData];
        }, 'Failed to retrieve user', 'User retrieved successfully');
    }
}

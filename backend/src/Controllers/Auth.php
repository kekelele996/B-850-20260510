<?php

namespace App\Controllers;

use App\Models\User;
use App\Middleware\AuthMiddleware;
use App\Utils\JWT;

class Auth extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register()
    {
        $data = $this->getInput();

        if (!isset($data['username']) || !isset($data['password'])) {
            $this->fail('Username and password are required', 400);
        }

        $existingUser = $this->userModel->findByUsername($data['username']);
        if ($existingUser) {
            $this->fail('Username already exists', 409);
        }

        $userId = $this->userModel->create($data);

        $payload = [
            'data' => [
                'id' => $userId,
                'username' => $data['username']
            ]
        ];

        $jwt = JWT::encode($payload);

        return $this->ok([
            'token' => $jwt,
            'user' => [
                'id' => $userId,
                'username' => $data['username']
            ]
        ], 'User registered successfully');
    }

    public function login()
    {
        $data = $this->getInput();

        if (!isset($data['username']) || !isset($data['password'])) {
            $this->fail('Username and password are required', 400);
        }

        $user = $this->userModel->findByUsername($data['username']);
        if (!$user) {
            $this->fail('Invalid credentials', 401);
        }

        if (!$this->userModel->verifyPassword($user, $data['password'])) {
            $this->fail('Invalid credentials', 401);
        }

        $payload = [
            'data' => [
                'id' => $user['id'],
                'username' => $user['username']
            ]
        ];

        $jwt = JWT::encode($payload);

        return $this->ok([
            'token' => $jwt,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username']
            ]
        ], 'Login successful');
    }

    public function me()
    {
        $userData = AuthMiddleware::requireAuth();
        return $this->ok(['user' => $userData], 'User retrieved successfully');
    }
}

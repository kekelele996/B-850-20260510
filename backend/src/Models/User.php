<?php

namespace App\Models;

use App\Models\Eloquent\User as EloquentUser;

class User
{
    public function findByUsername(string $username): ?array
    {
        $user = EloquentUser::where('username', $username)->first();
        return $user ? $user->toArray() : null;
    }

    public function findById(int $id): ?array
    {
        $user = EloquentUser::select('id', 'username', 'created_at')
            ->find($id);
        return $user ? $user->toArray() : null;
    }

    public function create(array $data): int
    {
        $user = EloquentUser::create([
            'username' => $data['username'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);
        return $user->id;
    }

    public function verifyPassword(array $user, string $password): bool
    {
        $eloquentUser = EloquentUser::find($user['id']);
        if (!$eloquentUser) {
            return false;
        }
        return password_verify($password, $eloquentUser->password_hash);
    }
}

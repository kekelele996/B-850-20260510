<?php

namespace App\Models;

use App\Models\Eloquent\Message as EloquentMessage;

class Message
{
    public function getAll(int $page = 1, int $limit = 10): array
    {
        $query = EloquentMessage::with('user:id,username')
            ->select('messages.*');

        $total = $query->count();
        $messages = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get()
            ->map(function ($message) {
                $array = $message->toArray();
                if ($message->user) {
                    $array['username'] = $message->user->username;
                }
                return $array;
            })
            ->toArray();

        return [
            'data' => $messages,
            'meta' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'last_page' => ceil($total / $limit)
            ]
        ];
    }

    public function findById(int $id): ?array
    {
        $message = EloquentMessage::with('user:id,username')->find($id);
        if (!$message) {
            return null;
        }
        $array = $message->toArray();
        if ($message->user) {
            $array['username'] = $message->user->username;
        }
        return $array;
    }

    public function create(array $data): int
    {
        $message = EloquentMessage::create([
            'content' => $data['content'],
            'user_id' => $data['user_id'],
        ]);
        return $message->id;
    }

    public function delete(int $id): bool
    {
        $message = EloquentMessage::find($id);
        if (!$message) {
            return false;
        }
        return $message->delete();
    }

    public function belongsToUser(int $messageId, int $userId): bool
    {
        $message = EloquentMessage::find($messageId);
        if (!$message) {
            return false;
        }
        return $message->user_id === $userId;
    }
}

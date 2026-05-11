<?php

namespace App\Controllers;

use App\Models\Message;
use App\Middleware\AuthMiddleware;

class Messages extends Controller
{
    private Message $messageModel;

    public function __construct()
    {
        $this->messageModel = new Message();
    }

    public function index()
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 10;

        $result = $this->messageModel->getAll($page, $limit);
        return $this->ok($result, 'Messages retrieved successfully');
    }

    public function store()
    {
        $user = AuthMiddleware::requireAuth();
        $data = $this->getInput();

        if (!isset($data['content']) || empty(trim($data['content']))) {
            $this->fail('Content is required', 400);
        }

        if (strlen($data['content']) > 500) {
            $this->fail('Content too long (max 500 characters)', 400);
        }

        $messageId = $this->messageModel->create([
            'content' => trim($data['content']),
            'user_id' => $user['id']
        ]);

        return $this->ok(
            ['message_id' => $messageId],
            'Message posted successfully',
            201
        );
    }

    public function delete(int $id)
    {
        $user = AuthMiddleware::requireAuth();

        if (!$this->messageModel->belongsToUser($id, $user['id'])) {
            $this->fail('Unauthorized to delete this message', 403);
        }

        if (!$this->messageModel->delete($id)) {
            $this->fail('Message not found', 404);
        }

        return $this->ok(null, 'Message deleted successfully');
    }
}

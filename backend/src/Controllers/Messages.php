<?php

namespace App\Controllers;

use App\Models\Message;
use App\Middleware\AuthMiddleware;
use App\Utils\Response;

class Messages
{
    private Message $messageModel;

    public function __construct()
    {
        $this->messageModel = new Message();
    }

    public function index(): void
    {
        try {
            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
            $limit = 10;

            $result = $this->messageModel->getAll($page, $limit);
            Response::success($result, 'Messages retrieved successfully');
        } catch (\Exception $e) {
            Response::error('Failed to fetch messages: ' . $e->getMessage(), 500);
        }
    }

    public function store(): void
    {
        $user = AuthMiddleware::requireAuth();
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['content']) || empty(trim($data['content']))) {
            Response::error('Content is required', 400);
        }

        if (strlen($data['content']) > 500) {
            Response::error('Content too long (max 500 characters)', 400);
        }

        try {
            $messageId = $this->messageModel->create([
                'content' => trim($data['content']),
                'user_id' => $user['id']
            ]);

            Response::success([
                'message_id' => $messageId
            ], 'Message posted successfully', 201);
        } catch (\Exception $e) {
            Response::error('Failed to post message: ' . $e->getMessage(), 500);
        }
    }

    public function delete(int $id): void
    {
        $user = AuthMiddleware::requireAuth();

        try {
            if (!$this->messageModel->belongsToUser($id, $user['id'])) {
                Response::error('Unauthorized to delete this message', 403);
            }

            if (!$this->messageModel->delete($id)) {
                Response::error('Message not found', 404);
            }

            Response::success(null, 'Message deleted successfully');
        } catch (\Exception $e) {
            Response::error('Failed to delete message: ' . $e->getMessage(), 500);
        }
    }
}

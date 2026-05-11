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
        Response::handle(function () {
            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
            $limit = 10;
            return $this->messageModel->getAll($page, $limit);
        }, 'Failed to fetch messages');
    }

    public function store(): void
    {
        Response::handle(function () {
            $user = AuthMiddleware::requireAuth();
            $data = json_decode(file_get_contents("php://input"), true);

            if (!isset($data['content']) || empty(trim($data['content']))) {
                Response::error('Content is required', 400);
            }

            if (strlen($data['content']) > 500) {
                Response::error('Content too long (max 500 characters)', 400);
            }

            $messageId = $this->messageModel->create([
                'content' => trim($data['content']),
                'user_id' => $user['id']
            ]);

            return Response::custom(
                ['message_id' => $messageId],
                'Message posted successfully',
                201
            );
        }, 'Failed to post message');
    }

    public function delete(int $id): void
    {
        Response::handle(function () use ($id) {
            $user = AuthMiddleware::requireAuth();

            if (!$this->messageModel->belongsToUser($id, $user['id'])) {
                Response::error('Unauthorized to delete this message', 403);
            }

            if (!$this->messageModel->delete($id)) {
                Response::error('Message not found', 404);
            }

            return Response::custom(null, 'Message deleted successfully');
        }, 'Failed to delete message');
    }
}

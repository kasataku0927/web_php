<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use PDO;

class HomeController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * API用: ホームページ情報取得
     */
    public function index(): void
    {
        $data = [
            'title' => 'ホームページ',
            'message' => 'Welcome to our website!',
            'current_time' => date('Y-m-d H:i:s'),
            'server_info' => [
                'php_version' => PHP_VERSION,
                'server_name' => $_SERVER['SERVER_NAME'] ?? 'localhost'
            ]
        ];

        $this->jsonResponse([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * API用: ユーザー情報取得
     */
    public function apiUserInfo(): void
    {
        try {
            // セッション開始
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            if (!isset($_SESSION['user_id'])) {
                $this->jsonResponse([
                    'error' => 'Unauthorized',
                    'message' => 'ログインが必要です'
                ], 401);
                return;
            }

            // 実際のユーザー情報を取得（将来的にはUserモデルを作成）
            $stmt = $this->db->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();

            if (!$user) {
                $this->jsonResponse([
                    'error' => 'User not found',
                    'message' => 'ユーザーが見つかりません'
                ], 404);
                return;
            }

            $this->jsonResponse([
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'created_at' => $user['created_at'],
                    'last_login' => $_SESSION['last_login'] ?? null
                ]
            ]);
        } catch (\Exception $e) {
            error_log("HomeController::apiUserInfo Error: " . $e->getMessage());

            $this->jsonResponse([
                'error' => 'Internal Server Error',
                'message' => 'ユーザー情報の取得に失敗しました'
            ], 500);
        }
    }

    /**
     * JSON レスポンスを返す（API用）
     */
    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

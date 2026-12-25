<?php
abstract class Controller
{
    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function checkApiToken(): void
    {
        $token = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $expected = 'Bearer SECRET_TOKEN_123';
        if ($token !== $expected) {
            $this->json(['error' => 'Unauthorized'], 401);
        }
    }
}
<?php
abstract class Controller
{
    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function render(string $template, array $data = []): void
    {
        View::render($template, $data);
    }

    protected function notFound(): void
    {
        http_response_code(404);
        View::render('errors/404', ['title' => '404']);
    }

    /** Значение из $_POST (обрезанное по краям) */
    protected function post(string $key, string $default = ''): string
    {
        return trim((string)($_POST[$key] ?? $default));
    }

    /** Проверка CSRF-токена для POST-форм */
    protected function verifyCsrf(): void
    {
        if (!csrf_check($_POST['_csrf'] ?? null)) {
            http_response_code(403);
            View::render('errors/403', ['title' => '403']);
            exit;
        }
    }

    /**
     * Защита API: только GET и токен в заголовке Authorization: Bearer <токен>.
     * Возвращает false, если ответ с ошибкой уже отправлен.
     */
    protected function authorizeApi(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Allow: GET');
            $this->json(['error' => 'Method not allowed'], 405);
            return false;
        }
        $header = get_authorization_header();
        $token = preg_match('/^Bearer\s+(.+)$/i', $header, $m) ? $m[1] : '';
        if ($token === '' || !hash_equals(API_TOKEN, $token)) {
            header('WWW-Authenticate: Bearer');
            $this->json(['error' => 'Unauthorized'], 401);
            return false;
        }
        return true;
    }
}

<?php
/**
 * Вспомогательные функции
 */

/** Экранирование вывода (защита от XSS) */
function e(mixed $str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function dd(mixed $var): void
{
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    die;
}

function old(string $key, string $default = ''): string
{
    return $_POST[$key] ?? $default;
}

// ---------- Функции высшего порядка (callback) ----------

/**
 * Применяет callback к каждой строке результата выборки из БД
 * и возвращает новый массив (исходный не меняется).
 */
function process_rows(array $rows, callable $callback): array
{
    $result = [];
    foreach ($rows as $key => $row) {
        $result[$key] = $callback($row);
    }
    return $result;
}

/** Оставляет только те строки, для которых callback вернул true */
function filter_rows(array $rows, callable $predicate): array
{
    $result = [];
    foreach ($rows as $row) {
        if ($predicate($row)) {
            $result[] = $row;
        }
    }
    return $result;
}

// ---------- Сессии: избранное и недавно просмотренные ----------

function favorites(): array
{
    return array_map('intval', $_SESSION['favorites'] ?? []);
}

function is_favorite(int $courseId): bool
{
    return in_array($courseId, favorites(), true);
}

function toggle_favorite(int $courseId): bool
{
    $list = favorites();
    if (in_array($courseId, $list, true)) {
        $list = array_values(array_diff($list, [$courseId]));
        $added = false;
    } else {
        $list[] = $courseId;
        $added = true;
    }
    $_SESSION['favorites'] = $list;
    return $added;
}

/** Запоминает последние 5 просмотренных курсов: [id => title] */
function remember_viewed(int $courseId, string $title): void
{
    $recent = $_SESSION['recent'] ?? [];
    unset($recent[$courseId]);
    $recent = [$courseId => $title] + $recent;
    $_SESSION['recent'] = array_slice($recent, 0, 5, true);
}

function recent_viewed(): array
{
    return $_SESSION['recent'] ?? [];
}

// ---------- Flash-сообщения ----------

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// ---------- CSRF ----------

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(?string $token): bool
{
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

// ---------- API: заголовок Authorization ----------

function get_authorization_header(): string
{
    foreach (['HTTP_AUTHORIZATION', 'REDIRECT_HTTP_AUTHORIZATION'] as $key) {
        if (!empty($_SERVER[$key])) {
            return trim($_SERVER[$key]);
        }
    }
    if (function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strtolower($name) === 'authorization') {
                return trim($value);
            }
        }
    }
    return '';
}

// ---------- Строки ----------

/** Длина строки в символах (работает и без расширения mbstring) */
function text_length(string $str): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($str, 'UTF-8');
    }
    return (int)preg_match_all('/./su', $str);
}

// Функции предметной области (вариант)
require_once __DIR__ . '/domain.php';

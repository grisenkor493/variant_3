<?php
class ErrorHandler
{
    public static function init(): void
    {
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    /**
     * Запись в logs/error.log. Если передан $trace - используется он,
     * иначе берётся текущий stack trace.
     */
    public static function log(string $message, ?string $trace = null): void
    {
        $logFile = __DIR__ . '/../../logs/error.log';
        $date = date('Y-m-d H:i:s');

        if ($trace === null) {
            $trace = '';
            foreach (array_slice(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS), 1, 8) as $i => $frame) {
                $trace .= sprintf(
                    "#%d %s(%d): %s\n",
                    $i,
                    $frame['file'] ?? 'unknown',
                    $frame['line'] ?? 0,
                    ($frame['class'] ?? '') . ($frame['type'] ?? '') . ($frame['function'] ?? 'unknown')
                );
            }
        }

        $entry = "[$date] $message\n$trace\n" . str_repeat('-', 80) . "\n";
        @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        if (!(error_reporting() & $errno)) {
            return false;
        }
        self::log("ERROR [$errno]: $errstr in $errfile:$errline");
        return true; // стандартный вывод PHP отключаем
    }

    public static function handleException(Throwable $e): void
    {
        self::log(
            'EXCEPTION ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine(),
            $e->getTraceAsString()
        );
        if (!headers_sent()) {
            http_response_code(500);
        }
        // Пользователю - только безопасное сообщение, без stack trace
        echo '<h1>500 - Внутренняя ошибка сервера</h1><p>Подробности записаны в лог.</p>';
    }

    public static function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            self::log("FATAL: {$error['message']} in {$error['file']}:{$error['line']}", '(shutdown)');
        }
    }
}

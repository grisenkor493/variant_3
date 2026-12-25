<?php
/**
 * Демонстрация перехвата ошибок: пользователь видит безопасное сообщение,
 * а stack trace пишется в logs/error.log.
 */
class DebugController extends Controller
{
    /** GET /debug/error - деление на ноль (исключение) */
    public function error(): void
    {
        $divider = 0;
        echo 10 / $divider;
    }

    /** GET /debug/notice - обращение к несуществующему индексу (warning) */
    public function notice(): void
    {
        $data = ['a' => 1];
        echo $data['missing'];
        echo 'Страница отработала, предупреждение записано в logs/error.log';
    }
}

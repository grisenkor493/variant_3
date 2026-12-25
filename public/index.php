<?php
declare(strict_types=1);

/**
 * Front Controller - точка входа приложения
 */
define('BASE_PATH', dirname(__DIR__));

// Ошибки никогда не выводим на экран - только в logs/error.log
error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once BASE_PATH . '/config/app.php';

if (!file_exists(BASE_PATH . '/config/db.php')) {
    http_response_code(500);
    exit('Создайте config/db.php на основе config/db.example.php');
}
require_once BASE_PATH . '/config/db.php';

spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $path = BASE_PATH . '/app/' . $dir . '/' . $class . '.php';
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

require_once BASE_PATH . '/app/helpers/functions.php';

ErrorHandler::init();

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// ---------- Маршруты ----------
$router = new Router();

$router->add('GET',  '/',                       'Home',       'index');

// Клиенты (основная сущность)
$router->add('GET',  '/client/list',            'Client',     'list');
$router->add('GET',  '/client/show/(\d+)',      'Client',     'show');
$router->add('GET',  '/client/create',          'Client',     'create');
$router->add('POST', '/client/create',          'Client',     'store');
$router->add('GET',  '/client/edit/(\d+)',      'Client',     'edit');
$router->add('POST', '/client/edit/(\d+)',      'Client',     'update');

// Абонементы
$router->add('GET',  '/membership/list',        'Membership', 'list');
$router->add('POST', '/membership/create',      'Membership', 'create');

// REST API (JSON)
$router->add('GET',  '/api/clients',            'Api',        'clients');
$router->add('GET',  '/api/clients/(\d+)',      'Api',        'client');
$router->add('GET',  '/api/memberships',        'Api',        'memberships');
$router->add('POST', '/api/clients',            'Api',        'clients');     // вернёт 405
$router->add('POST', '/api/memberships',        'Api',        'memberships'); // вернёт 405

// Демонстрация перехвата ошибок (logs/error.log)
$router->add('GET',  '/debug/error',            'Debug',      'error');
$router->add('GET',  '/debug/notice',           'Debug',      'notice');

$router->dispatch($_SERVER['REQUEST_URI']);

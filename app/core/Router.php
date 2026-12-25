<?php
class Router
{
    private array $routes = [];

    public function add(string $method, string $pattern, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'pattern'    => $pattern,
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function dispatch(string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            $pattern = '#^' . $route['pattern'] . '$#';
            if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $controllerClass = $route['controller'] . 'Controller';

                if (class_exists($controllerClass) && method_exists($controllerClass, $route['action'])) {
                    $controller = new $controllerClass();
                    call_user_func_array([$controller, $route['action']], $matches);
                    return;
                }
            }
        }

        http_response_code(404);
        View::render('errors/404', ['title' => '404']);
    }
}

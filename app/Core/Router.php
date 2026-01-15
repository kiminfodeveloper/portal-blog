<?php
namespace App\Core;

class Router {
    protected $routes = [];

    public function add($method, $route, $controller) {
        $this->routes[] = [
            'method' => $method,
            'route' => $route,
            'controller' => $controller
        ];
    }

    public function dispatch($uri, $method) {
        $uri = parse_url($uri, PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            $pattern = str_replace(['/', '{id}', '{slug}'], ['\/', '(\d+)', '([a-z0-9\-]+)'], $route['route']);
            if ($route['method'] === $method && preg_match('/^' . $pattern . '$/', $uri, $matches)) {
                array_shift($matches);
                [$controllerName, $action] = explode('@', $route['controller']);
                $controllerName = "App\\Controllers\\" . $controllerName;
                $controller = new $controllerName();
                return call_user_func_array([$controller, $action], $matches);
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}

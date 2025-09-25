<?php

namespace App\Core;

class Router
{
    private $routes = [];

    public function add($method, $url, $controller, $action, $roles = [])
    {
        $this->routes[] = compact('method', 'url', 'controller', 'action', 'roles');
    }

    public function run()
    {
        $url = $_GET['url'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/{[^\/]+}/', '([^/]+)', $route['url']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $url, $matches) && $method === $route['method']) {
                array_shift($matches); // Remove full match

                $controllerName = 'App\\Controllers\\' . $route['controller'];
                $action = $route['action'];

                if (class_exists($controllerName)) {
                    $controller = new $controllerName();

                    // Verificar nível de acesso
                    if (!empty($route['roles'])) {
                        $userRole = $_SESSION['nivel_acesso'] ?? null;
                        if (!in_array($userRole, $route['roles'])) {
                            die("Acesso negado.");
                        }
                    }

                    if (method_exists($controller, $action)) {
                        call_user_func_array([$controller, $action], $matches);
                        return;
                    }
                }
            }
        }

        http_response_code(404);
        include '../app/views/error/404.php';
    }
}
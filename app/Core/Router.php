<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function add($method, $path, $controller, $action, $middleware = []) {
        // Convert path with params to regex (e.g., /user/edit/{id} -> /user/edit/(\d+))
        $pathRegex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $path);
        $pathRegex = "#^" . $pathRegex . "$#";
        
        $this->routes[] = [
            'method' => $method,
            'path' => $pathRegex,
            'controller' => $controller,
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    public function get($path, $controller, $action, $middleware = []) {
        $this->add('GET', $path, $controller, $action, $middleware);
    }

    public function post($path, $controller, $action, $middleware = []) {
        $this->add('POST', $path, $controller, $action, $middleware);
    }

    public function dispatch($uri, $method) {
        $uri = parse_url($uri, PHP_URL_PATH);
        if ($uri === '') {
            $uri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['path'], $uri, $matches)) {
                
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Run Middleware (simple implementation)
                foreach ($route['middleware'] as $mw) {
                    $mwInstance = new $mw();
                    if (!$mwInstance->handle()) {
                        return; // Middleware should handle redirects/responses if failed
                    }
                }

                $controllerClass = "App\\Controllers\\" . $route['controller'];
                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $route['action'])) {
                        call_user_func_array([$controller, $route['action']], array_values($params));
                        return;
                    }
                }
            }
        }

        // 404 Not Found
        header("HTTP/1.0 404 Not Found");
        echo "404 Not Found";
    }
}

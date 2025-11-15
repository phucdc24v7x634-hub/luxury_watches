<?php
namespace App\Core;

class Router {
    private $routes = [];
    private $notFoundCallback;

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function set404($callback) {
        $this->notFoundCallback = $callback;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = rtrim($path, '/') ?: '/';

      
        if (isset($this->routes[$method][$path])) {
            $callback = $this->routes[$method][$path];
            return $this->executeCallback($callback);
        }

        
        foreach ($this->routes[$method] as $route => $callback) {
            $pattern = $this->buildPattern($route);
            
            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                return $this->executeCallback($callback, $matches);
            }
        }

        
        if ($this->notFoundCallback) {
            return $this->executeCallback($this->notFoundCallback);
        }

        http_response_code(404);
        echo "404 - Page Not Found";
    }

    private function buildPattern($route) {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route);
        return '#^' . $pattern . '$#';
    }

    private function executeCallback($callback, $params = []) {
        if (is_array($callback)) {
            $controller = new $callback[0];
            $method = $callback[1];
            return call_user_func_array([$controller, $method], $params);
        }
        
        return call_user_func_array($callback, $params);
    }
}
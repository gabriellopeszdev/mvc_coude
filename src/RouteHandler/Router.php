<?php
namespace Lopee\MvcCoude\RouteHandler;

class Router {
    private $routes = [];

    public function add($method, $path, $handler) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function get($path, $handler) {
        $this->add('GET', $path, $handler);
    }

    public function post($path, $handler) {
        $this->add('POST', $path, $handler);
    }

    public function dispatch($uri, $method) {
        foreach ($this->routes as $route) {
            if ($route['path'] === $uri && $route['method'] === strtoupper($method)) {
                $handler = $route['handler'];
                if (is_array($handler)) {
                    $controller = new $handler[0]();
                    $action = $handler[1];
                    return $controller->$action();
                } else if (is_callable($handler)) {
                    return $handler();
                }
            }
        }
        
        http_response_code(404);
        echo "404 Not Found";
    }
}

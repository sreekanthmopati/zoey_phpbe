<?php

class Router {

    private $routes = [];

    public function get($path, $callback) {
        $this->routes["GET"][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes["POST"][$path] = $callback;
    }

    public function put($path, $callback) {
        $this->routes["PUT"][$path] = $callback;
    }

    public function delete($path, $callback) {
        $this->routes["DELETE"][$path] = $callback;
    }

    public function resolve($method, $uri) {

        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = str_replace("/zoey-api", "", $uri);

        foreach ($this->routes[$method] ?? [] as $route => $callback) {

            $pattern = preg_replace("#\{[a-zA-Z]+\}#", "([0-9]+)", $route);

            if (preg_match("#^$pattern$#", $uri, $matches)) {
                array_shift($matches);
                return call_user_func_array($callback, $matches);
            }
        }

        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Route not found"
        ]);
    }
}
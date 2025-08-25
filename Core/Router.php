<?php
namespace Core;

class Router {
    private static array $routes = [];

    public static function get(string $uri, $action) {
        self::$routes['GET'][$uri] = $action;
    }

    public static function post(string $uri, $action) {
        self::$routes['POST'][$uri] = $action;
    }

    public static function dispatch($uri, $method) {
        $uri = parse_url($uri, PHP_URL_PATH);

        $action = null;
        $params = [];

        foreach (self::$routes[$method] ?? [] as $route => $routeAction) {
            $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '([^/]+)', $route);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $uri, $matches)) {
                $action = $routeAction;
                array_shift($matches);
                $params = $matches;
                break;
            }
        }

        if (!$action) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        if (is_callable($action)) {
            call_user_func_array($action, $params);
        } elseif (is_array($action)) {
            [$controller, $method] = $action;
            $obj = new $controller();
            call_user_func_array([$obj, $method], $params);
        }
    }
}

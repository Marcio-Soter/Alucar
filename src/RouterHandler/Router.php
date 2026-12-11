<?php

namespace Marcio\Alucar\RouterHandler;

class Router
{
    private static array $routes = [];

    public static function get(string $path, string $controller, string $method): void
    {
        self::add('GET', $path, $controller, $method);
    }

    public static function post(string $path, string $controller, string $method): void
    {
        self::add('POST', $path, $controller, $method);
    }

    private static function add(string $httpMethod, string $path, string $controller, string $method): void
    {
        self::$routes[$httpMethod]['/' . trim($path, '/')] = [$controller, $method];
    }

    public static function dispatch(string $httpMethod, string $uri): void
    {
        $uri = '/' . trim($uri, '/');
        $rota = self::$routes[$httpMethod][$uri] ?? null;

        if ($rota === null) {
            http_response_code(404);
            echo '404 - Página não encontrada';
            return;
        }

        [$controller, $method] = $rota;

        if (!class_exists($controller) || !method_exists($controller, $method)) {
            http_response_code(500);
            echo "Erro: $controller::$method não existe";
            return;
        }

        (new $controller())->$method();

    }
}
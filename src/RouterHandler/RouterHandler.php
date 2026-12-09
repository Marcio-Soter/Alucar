<?php

namespace Marcio\Alucar\RouterHandler;
use Marcio\Alucar\Controllers\UsuarioController;

class RouterHandler
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = $handler;
    }

    public function handle(string $method, string $uri): void
    {
        $uri = '/' . trim($uri, '/');
        $handler = $this->routes[$method][$uri] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '404 - Página não encontrada';
            return;
        }

        $handler();
    }
}
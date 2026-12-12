<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Router
{
    /** @var array<string, array<string, callable|array{class-string, string}>> */
    private array $routes = [];
    private $notFoundHandler = null;

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function put(string $path, callable|array $handler): void
    {
        $this->routes['PUT'][$this->normalize($path)] = $handler;
    }

    public function delete(string $path, callable|array $handler): void
    {
        $this->routes['DELETE'][$this->normalize($path)] = $handler;
    }

    public function setNotFound(callable $handler): void
    {
        $this->notFoundHandler = $handler;
    }

    public function dispatch(?string $method = null, ?string $uri = null): void
    {
        $request = new Request($method ?? 'GET', $uri ?? '/');
        $handler = $this->routes[$request->method()][$request->path()] ?? null;

        if ($handler === null) {
            http_response_code(404);
            if ($this->notFoundHandler !== null) {
                ($this->notFoundHandler)($request);
                return;
            }

            echo '<h1>Página no encontrada</h1>';
            return;
        }

        if (is_array($handler)) {
            [$class, $action] = $handler;
            $controller = new $class();
            $controller->{$action}($request);
            return;
        }

        $handler($request);
    }

    private function normalize(string $path): string
    {
        return '/' . trim($path, '/');
    }
}

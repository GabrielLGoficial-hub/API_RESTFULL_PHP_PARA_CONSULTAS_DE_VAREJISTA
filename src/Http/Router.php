<?php

namespace App\Http;

final class Router
{
    private array $routes = [];

    private function add(callable $handler, string $route, string $httpMethod): void
    {
        $pattern = preg_replace('/\{(\w+)\}/', '(?<$1>[^/]+)', $route);
        $this->routes[] = [$httpMethod, "#^{$pattern}$#D", $handler];
    }

    public function get(callable $handler, string $route): void
    {
        $this->add($handler, $route, "GET");
    }

    public function dispatch(string $httpMethod, string $uri): mixed
    {
        $url = parse_url($uri, PHP_URL_PATH) ?? '/';
        $pathExists = false;

        foreach ($this->routes as [$routeMethod, $pattern, $handler]) {
            if (!preg_match($pattern, $url, $matches)) {
                continue;
            }

            if ($routeMethod === $httpMethod) {
                $params = array_filter($matches, is_string(...), ARRAY_FILTER_USE_KEY);
                return $handler(...$params);
            }

            $pathExists = true;
        }

        throw $pathExists
            ? new HttpException('Método não permitido', 405)
            : new HttpException('Rota não encontrada', 404);
    }
}

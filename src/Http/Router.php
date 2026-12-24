<?php
final class Router
{
    private array $routes = [];
    private string $httpMethod;
    private string $uri;

    public function __construct(string $httpMethod, string $uri)
    {
        $this->httpMethod = $httpMethod;
        $this->uri = $uri;
    }

    private function verifyGetRouteExists(): bool
    {
        return $this->httpMethod === "GET" && in_array($this->uri, self::GET_ROUTES);
    }

    private function putRoute(callable $handler, string $route):void{
        $pattern = preg_replace('/\{(\w+)\}/', '(?<$1>[^/]+)', $route);
        $this->routes[] = "#^{$pattern}$#D";
        
    }

    public function requireProductRoute(): void
    {
        if ($this->verifyGetRouteExists()) {
            require_once __DIR__ . "/../src/controller/productController.php";
        }
    }
}

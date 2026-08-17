<?php

namespace App;

class Application
{
    public function __construct(
        public readonly Mode $mode
    )
    {
    }

    private function getRoute(string $method, string $uri): ?string
    {
        if ($method === 'GET') {
            return match ($uri) {
                '/' => 'Hello World!',
                default => null,
            };
        }

        if ($method === 'POST') {
            return match ($uri) {
                default => null,
            };
        }

        return null;
    }

    public function run(): never
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];

        $route = $this->getRoute($method, $uri);
        if ($route === null) {
            http_response_code(404);
            header('Content-Type: text/html; charset=utf-8');
            echo '404 Not Found';
            exit;
        }

        echo $route;
        exit;
    }
}

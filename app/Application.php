<?php

namespace App;

use App\Actions\ActionInterface;
use App\Actions\GetShortUrlAction;
use App\Actions\HomeAction;
use App\Actions\ShortenAction;
use App\Repositories\LinkRepository;
use PDO;

class Application
{
    public function __construct(
        public readonly Mode $mode,
        public readonly PDO $db
    )
    {
    }

    private function getRoute(string $method, string $uri): ActionInterface|null
    {
        $repository = LinkRepository::instance($this->db);

        if ($method === 'GET') {
            return match (true) {
                $uri === '/' => new HomeAction(),
                preg_match('#^/(.*)#', $uri) !== false => new GetShortUrlAction($repository),
                default => null,
            };
        }

        if($method === 'OPTIONS') {
            dd('stopped');
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
            exit;
        }

        if ($method === 'POST') {
            return match ($uri) {
                '/create' => new ShortenAction($repository),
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

        $data = $_REQUEST;

        // @todo check Accept as well.
        if($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);

        }

        $route->handler($data);
        exit;
    }
}

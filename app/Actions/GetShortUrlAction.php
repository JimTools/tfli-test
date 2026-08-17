<?php

namespace App\Actions;

use App\Repositories\LinkRepository;
use http\Header;
use function App\dd;

class GetShortUrlAction implements ActionInterface
{
    public function __construct(private readonly LinkRepository $repository)
    {
    }

    public function handler(array $request): void
    {
        $slug = trim($_SERVER['REQUEST_URI'], '/');

        $link = $this->repository->findValidUrlBySlug($slug);
        if ($link === null) {
            http_response_code(404);
            header('Content-Type: text/html; charset=utf-8');
            echo '404: Not Found';
            exit;
        }

        header('Location: ' . $link->url);

    }
}

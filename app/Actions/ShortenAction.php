<?php

namespace App\Actions;

use App\Repositories\LinkRepositoryInterface;
use App\Validators\ShortenValidator;
use function App\dd;

class ShortenAction implements ActionInterface
{
    public function __construct(private readonly LinkRepositoryInterface $repository)
    {

    }

    public function handler(array $request): void
    {

        $validator = new ShortenValidator();
        if (!$validator->validate($request)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['errors' => $validator->toArray()]);
            exit;
        }

        $slug = $this->repository->store($validator->toObject($request));

        header('Content-Type: application/json');
        echo json_encode([
            'message' => 'Here is you link',
            'link' => sprintf('%s://%s/%s', $_SERVER['REQUEST_SCHEME'] ?? 'http', $_SERVER['HTTP_HOST'] , $slug),
        ]);
    }
}

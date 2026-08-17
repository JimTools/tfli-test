<?php

declare(strict_types=1);

namespace App\Repositories;

use App\ValueObject\Link;
use DateTimeImmutable;
use PDO;
use function App\base64_url_encode;

class LinkRepository implements LinkRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function store(Link $link): string
    {
        $lastId = (int)$this->pdo->lastInsertId('links') + 1;
        $slug = $this->generateSlug($lastId);

        $url = $link->url;
        $expiry = $link->expiry->getTimestamp();
        $now = (new DateTimeImmutable())->getTimestamp();

        $stmt = $this->pdo->prepare('INSERT INTO links (url, slug, expires_at,  created_at) VALUES (:url, :slug, :expiry, :created)');
        $stmt->bindParam('url', $url);
        $stmt->bindParam('slug', $slug);
        $stmt->bindParam('expiry', $expiry, PDO::PARAM_INT);
        $stmt->bindParam('created', $now, PDO::PARAM_INT);

        $stmt->execute();

        return $slug;
    }

    private function generateSlug(int $id): string
    {
        return base64_url_encode((string) $id . random_bytes(4));
    }
}

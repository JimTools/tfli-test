<?php

declare(strict_types=1);

namespace App\Repositories;

use App\ValueObject\Link;
use DateTimeImmutable;
use PDO;
use Random\RandomException;
use function App\base64_url_encode;

class LinkRepository implements LinkRepositoryInterface
{
    private static ?LinkRepository $instance = null;

    private function __construct(private readonly PDO $pdo)
    {
    }

    public static function instance(PDO $pdo): LinkRepository
    {
        if (self::$instance === null) {
            self::$instance = new LinkRepository($pdo);
        }

        return self::$instance;
    }

    public function store(Link $link): string
    {
        $lastId = (int)$this->pdo->lastInsertId('links') + 1;
        $slug = $this->generateSlug($lastId);

        $url = $link->url;
        $expiry = $link->expiry?->getTimestamp();
        $now = (new DateTimeImmutable())->getTimestamp();

        $stmt = $this->pdo->prepare('INSERT INTO links (url, slug, expires_at,  created_at) VALUES (:url, :slug, :expiry, :created)');
        $stmt->bindParam('url', $url);
        $stmt->bindParam('slug', $slug);
        $stmt->bindParam('expiry', $expiry, PDO::PARAM_INT);
        $stmt->bindParam('created', $now, PDO::PARAM_INT);

        $stmt->execute();

        return $slug;
    }

    public function findValidUrlBySlug(string $slug): ?Link
    {
        $stmt = $this->pdo->prepare("SELECT url, expires_at FROM links WHERE slug = :slug AND (expires_at IS NULL OR datetime('now') < expires_at) LIMIT 1");
        $stmt->bindParam('slug', $slug);
        $stmt->execute();

        $row = $stmt->fetch();
        if ($row === false){
            return null;
        }

        return new Link(
            null,
            $row['url'],
            $slug,
            $row['expires_at']  !== null ?  DateTimeImmutable::createFromFormat('U', (string) $row['expires_at']) : null,
        );
    }


    /**
     * @throws RandomException
     */
    private function generateSlug(int $id): string
    {
        return base64_url_encode($id . random_bytes(4));
    }
}

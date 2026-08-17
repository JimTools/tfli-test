<?php

namespace App\Repositories;

use App\ValueObject\Link;

interface LinkRepositoryInterface
{
    public function store(Link $link): string;

    public function findValidUrlBySlug(string $slug): ?Link;

}

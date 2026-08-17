<?php

namespace App\ValueObject;

use DateTimeInterface;

readonly class Link implements ObjectInterface
{
    public function __construct(
        public ?int $id = null,
        public string             $url,
        public ?string $slug,
        public ?DateTimeInterface $expiry,
        public ?DateTimeInterface $created = null,
    )
    {
    }
}

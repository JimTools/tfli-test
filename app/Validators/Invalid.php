<?php

namespace App\Validators;

readonly class Invalid
{
    public function __construct(
        public string $field,
        public mixed  $value,
        public string $reason
    )
    {
    }
}

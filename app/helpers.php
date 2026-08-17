<?php

declare(strict_types=1);

namespace App;

function dd(...$args): never
{
    var_dump(...$args);
    exit;
}

function base64_url_encode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

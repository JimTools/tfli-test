<?php

namespace App\Actions;

interface ActionInterface
{
    public function handler(array $request): void;
}

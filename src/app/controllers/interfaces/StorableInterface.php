<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface StorableInterface
{
    public function store(array $data): bool;
}
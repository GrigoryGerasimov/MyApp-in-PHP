<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface OneReadableInterface
{
    public function readById(string $id): array;
}
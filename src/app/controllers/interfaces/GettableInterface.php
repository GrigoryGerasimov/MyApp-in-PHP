<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface GettableInterface
{
    public function get(string|int $id): ?array;
}
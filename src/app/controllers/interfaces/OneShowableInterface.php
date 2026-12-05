<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface OneShowableInterface
{
    public function showById(string $id): void;
}
<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface ShowableInterface
{
    public function show(string $id): void;
}
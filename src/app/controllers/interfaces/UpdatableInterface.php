<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface UpdatableInterface
{
    public function update(string $id): void;
}
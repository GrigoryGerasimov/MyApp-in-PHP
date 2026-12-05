<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface DestroyableInterface
{
    public function destroy(string $id): int|string;
}
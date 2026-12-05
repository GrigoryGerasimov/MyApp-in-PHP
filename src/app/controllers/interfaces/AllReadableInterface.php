<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface AllReadableInterface
{
    public function readAll(): array;
}
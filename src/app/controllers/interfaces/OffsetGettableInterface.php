<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface OffsetGettableInterface
{
    public function getOffset(string|int $limit, string|int $offset): array;
}
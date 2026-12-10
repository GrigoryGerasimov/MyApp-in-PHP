<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface CountableInterface
{
    public function count(): array;
}
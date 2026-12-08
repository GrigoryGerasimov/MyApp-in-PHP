<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface RetrievableInterface
{
    public function retrieve(): ?array;
}
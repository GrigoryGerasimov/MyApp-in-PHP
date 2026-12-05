<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface EditableInterface
{
    public function edit(string $id): void;
}
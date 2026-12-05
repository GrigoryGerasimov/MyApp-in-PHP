<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\Controllers\interfaces\ControllerInterface;

abstract class AbstractController implements ControllerInterface
{
    abstract public function create(): void;
    abstract public function store(array $data): bool;
    abstract public function showAll(): void;
    abstract public function readAll(): array;
    abstract public function showById(string $id): void;
    abstract public function readById(string $id): array;
    abstract public function edit(string $id): void;
    abstract public function update(string $id, array $data): int|string;
    abstract public function destroy(string $id): int|string;
}
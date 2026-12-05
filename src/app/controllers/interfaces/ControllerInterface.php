<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface ControllerInterface
{
    public function create(): void;
    public function store(array $data): bool;
    public function showAll(): void;
    public function readAll(): array;
    public function showById(string $id): void;
    public function readById(string $id): array;
    public function edit(string $id): void;
    public function update(string $id, array $data): int|string;
    public function destroy(string $id): int|string;
}
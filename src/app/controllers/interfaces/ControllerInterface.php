<?php

declare(strict_types=1);

namespace MyApp\Controllers\interfaces;

interface ControllerInterface
{
    public function create(): void;
    public function store(array $data);
    public function showAll(): void;
    public function readAll();
    public function showById(string $id): void;
    public function readById(string $id);
    public function edit(string $id): void;
    public function update(string $id, array $data);
    public function destroy(string $id);
}
<?php


declare(strict_types=1);

namespace MyApp\App\app\controllers;


use MyApp\App\app\controllers\interfaces\ControllerInterface;


error_reporting(E_ALL);

abstract class AbstractController implements ControllerInterface
{
    abstract public function create(): void;
    abstract public function store(array $data): int;
    abstract public function showAll(): void;
    abstract public function readAll(): array;
    abstract public function showById(string $id): void;
    abstract public function readById(string $id): ?array;
    abstract public function edit(string $id): void;
    abstract public function update(string $id, array $data): int;
    abstract public function destroy(string $id): void;
}
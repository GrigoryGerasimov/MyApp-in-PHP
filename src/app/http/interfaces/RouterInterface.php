<?php

declare(strict_types=1);

namespace MyApp\Http\interfaces;

use MyApp\Controllers\interfaces\ControllerInterface;

interface RouterInterface
{
    static public function getAll(ControllerInterface $controller): void;
    static public function getOne(ControllerInterface $controller, ?string $id): void;
    static public function post(ControllerInterface $controller): void;
    static public function patch(ControllerInterface $controller, ?string $id): void;
    static public function delete(ControllerInterface $controller, ?string $id): void;
}
<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Http\interfaces\RouterInterface;

abstract class AbstractRouter implements RouterInterface
{
    abstract static public function getAll(ControllerInterface $controller): void;
    abstract static public function getOne(ControllerInterface $controller, ?string $id): void;
    abstract static public function post(ControllerInterface $controller): void;
    abstract static public function patch(ControllerInterface $controller, ?string $id): void;
    abstract static public function delete(ControllerInterface $controller, ?string $id): void;
}
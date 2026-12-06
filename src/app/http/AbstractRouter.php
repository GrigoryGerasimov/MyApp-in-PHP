<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Http\interfaces\RouterInterface;

abstract class AbstractRouter implements RouterInterface
{
    abstract public static function get(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
    abstract public static function post(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
    abstract public static function patch(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
    abstract public static function delete(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
}
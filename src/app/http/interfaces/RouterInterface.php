<?php

declare(strict_types=1);

namespace MyApp\Http\interfaces;

use MyApp\Controllers\interfaces\ControllerInterface;

interface RouterInterface
{
    public static function get(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
    public static function post(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
    public static function patch(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
    public static function delete(string $requestUri, ControllerInterface $controller, string $controllerMethod): void;
}
<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\Http\interfaces\RouterInterface;

abstract class AbstractRouter implements RouterInterface
{
    abstract public static function get(string $requestUri, callable $controllerMethod): static;
    abstract public static function post(string $requestUri, callable $controllerMethod): static;
    abstract public static function patch(string $requestUri, callable $controllerMethod): static;
    abstract public static function delete(string $requestUri, callable $controllerMethod): static;
}
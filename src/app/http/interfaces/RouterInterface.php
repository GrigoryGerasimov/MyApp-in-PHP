<?php

declare(strict_types=1);

namespace MyApp\Http\interfaces;

interface RouterInterface
{
    public static function get(string $requestUri, callable $controllerMethod): string;
    public static function post(string $requestUri, callable $controllerMethod): string;
    public static function patch(string $requestUri, callable $controllerMethod): string;
    public static function delete(string $requestUri, callable $controllerMethod): string;
}
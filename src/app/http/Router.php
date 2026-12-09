<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\Http\enums\HttpMethodsEnum;
use MyApp\Core\exceptions\PageNotFoundException;
use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Core\middleware\traits\GuardTrait;
use MyApp\Core\middleware\traits\ProtectTrait;

class Router extends AbstractRouter
{    
    use GuardTrait, ProtectTrait;
    
    private static array $routes = [];
    
    protected static function matchRoutes(string $requestUri): bool
    {
        return $requestUri === static::parseRequestUri();
    }
    
    protected static function parseRequestUri(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        return mb_trim(string: $path, characters: '/', encoding: 'UTF-8');
    }
    
    protected static function parseId(string $requestUri): ?string
    {
        $matches = [];
        return preg_match('#(\d+)#', $requestUri, $matches) ? $matches[1] : null;
    }
    
    protected static function normalizeId(string $requestUri, ?string $id)
    {
        $pattern = '#{[a-zA-Z_][a-zA-Z0-9_]*\}#D';
        return preg_match($pattern, $requestUri) === 1 ? preg_replace($pattern, $id, $requestUri) : $requestUri;
    }
    
    protected static function getHttpRequestMethod(): HttpMethodsEnum
    {
        $serverRequestMethod = array_key_exists('REQUEST_METHOD', $_SERVER) ? $_SERVER['REQUEST_METHOD'] : 'GET';
        return HttpMethodsEnum::getHttpRequestMethod($serverRequestMethod);
    }
    
    protected static function matchRequestMethods(): array
    {
        $httpRequestMethod = static::getHttpRequestMethod();
        return array(
            'GET' => $httpRequestMethod === HttpMethodsEnum::GET,
            'POST' => $httpRequestMethod === HttpMethodsEnum::POST,
            'PATCH' => $httpRequestMethod === HttpMethodsEnum::PATCH,
            'DELETE' => $httpRequestMethod === HttpMethodsEnum::DELETE
        );
    }
    
    protected static function getMatchedRoutes(string $requestUri)
    {
        $id = self::parseId(self::parseRequestUri());
        $routesMatched = !is_null($id) ? self::matchRoutes(self::normalizeId($requestUri, $id)) : self::matchRoutes($requestUri);
        return [$id, $routesMatched];
    }
    
    protected static function catalogize(string $routeId, string $requestUri, bool $routesMatched, array $requestMethods, callable $controllerMethod, ?string $id = null): void
    {
        static::$routes[$routeId] = array(
            'requestUri' => $requestUri,
            'routesMatched' => $routesMatched,
            'requestMethods' => $requestMethods,
            'controllerMethod' => $controllerMethod,
            'id' => $id
        );
    }
    
    public static function only(ControllerInterface $controller, array $userRoles): void
    {
        if (static::$routes[array_key_last(static::$routes)]['routesMatched']) {
            static::guard($controller, $userRoles);
        } else {
            static::dispatch();
        }
    }
    
    public static function never(ControllerInterface $controller, array $userRoles): void
    {
        if (static::$routes[array_key_last(static::$routes)]['routesMatched']) {
            static::protect($controller, $userRoles);
        } else {
            static::dispatch();
        }
    }
    
    public static function get(string $requestUri, callable $controllerMethod): string
    {
        list($id, $routesMatched) = static::getMatchedRoutes($requestUri);
        $routeId = $requestUri . '-' . HttpMethodsEnum::GET->value;
        static::catalogize($routeId, $requestUri, $routesMatched, [HttpMethodsEnum::GET], $controllerMethod, $id);
        return static::class;
    }
    
    public static function post(string $requestUri, callable $controllerMethod): string
    {
        $routesMatched = self::matchRoutes($requestUri);
        $routeId = $requestUri . '-' . HttpMethodsEnum::POST->value;
        static::catalogize($routeId, $requestUri, $routesMatched, [HttpMethodsEnum::POST], $controllerMethod);
        return static::class;
    }
    
    public static function patch(string $requestUri, callable $controllerMethod): string
    {
        list($id, $routesMatched) = static::getMatchedRoutes($requestUri);
        $routeId = $requestUri . '-' . HttpMethodsEnum::PATCH->value;
        static::catalogize($routeId, $requestUri, $routesMatched, [HttpMethodsEnum::POST, HttpMethodsEnum::PATCH], $controllerMethod, $id);
        return static::class;
    }
    
    public static function delete(string $requestUri, callable $controllerMethod): string
    {
        list($id, $routesMatched) = static::getMatchedRoutes($requestUri);
        $routeId = $requestUri . '-' . HttpMethodsEnum::DELETE->value;
        static::catalogize($routeId, $requestUri, $routesMatched, [HttpMethodsEnum::POST, HttpMethodsEnum::DELETE], $controllerMethod, $id);
        return static::class;
    }
    
    public static function dispatch()
    {
        foreach(static::$routes as $route) {
            if ($route['routesMatched'] && in_array(static::getHttpRequestMethod(), $route['requestMethods'])) {
                call_user_func($route['controllerMethod'], $route['id']);
            }
        }
    }
    
    public static function error()
    {
        foreach(array_keys(static::$routes) as $routePath) {
            if (!str_contains($routePath, static::parseRequestUri())) {
                throw new PageNotFoundException();
            }
        }
    }
}
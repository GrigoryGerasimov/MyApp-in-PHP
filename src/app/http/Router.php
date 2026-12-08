<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\Http\enums\HttpMethodsEnum;
use MyApp\Core\exceptions\IdNotFoundException;
use MyApp\Controllers\interfaces\ControllerInterface;

use function MyApp\Core\utils\redirect;
use function MyApp\Core\middleware\checkAuth;
use function MyApp\Core\utils\logg;
use MyApp\Core\exceptions\UserNotFoundException;

class Router extends AbstractRouter
{    
    protected static function matchRoutes(string $requestUri): bool
    {
        return $requestUri === self::parseRequestUri();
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
    
    protected static function normalizeId(string $requestUri, string $id)
    {
        $pattern = '#\{[a-zA-Z_][a-zA-Z0-9_]*\}#D';
        return preg_match($pattern, $requestUri) === 1 ? preg_replace($pattern, $id, $requestUri) : $requestUri;
    }
    
    protected static function matchRequestMethods(): array
    {
        $serverRequestMethod = array_key_exists('REQUEST_METHOD', $_SERVER) ? $_SERVER['REQUEST_METHOD'] : 'GET';
        $httpRequestMethod = HttpMethodsEnum::getHttpRequestMethod($serverRequestMethod);
        return array(
            'GET' => $httpRequestMethod === HttpMethodsEnum::GET,
            'POST' => $httpRequestMethod === HttpMethodsEnum::POST,
            'PATCH' => $httpRequestMethod === HttpMethodsEnum::PATCH,
            'DELETE' => $httpRequestMethod === HttpMethodsEnum::DELETE
        );
    }
    
    public static function guard(ControllerInterface $roleController, array $userRoles): static
    {
        if (is_null(checkAuth())) {
            throw new UserNotFoundException('Usuario no existe');
        }
        $roleTitle = $roleController->get(checkAuth()['role'])['title'];
        foreach($userRoles as $userRole) {
            logg($userRole, true);
            if ($roleTitle !== $userRole) {
                $_SESSION['failure'] = 'Desafortunadamente no estás autorizad@ para acceder a esta sección';
                redirect('/');
                exit;
            }
        }
        return new static();
    }
    
    public static function get(string $requestUri, callable $controllerMethod): static
    {
        $id = self::parseId(self::parseRequestUri());
        $routesMatched = !is_null($id) ? self::matchRoutes(self::normalizeId($requestUri, $id)) : self::matchRoutes($requestUri);
        if($routesMatched && self::matchRequestMethods()['GET']) {
            call_user_func($controllerMethod, $id ?? null);
        }
        return new static();
    }
    
    public static function post(string $requestUri, callable $controllerMethod): static
    {
        $routesMatched = self::matchRoutes($requestUri);
        if($routesMatched && self::matchRequestMethods()['POST']) {
            call_user_func($controllerMethod);
        }
        return new static();
    }
    
    public static function patch(string $requestUri, callable $controllerMethod): static
    {
        $id = self::parseId(self::parseRequestUri());
        $routesMatched = !is_null($id) ? self::matchRoutes(self::normalizeId($requestUri, $id)) : throw new IdNotFoundException('Identificador no existe');
        if($routesMatched && (self::matchRequestMethods()['POST'] || self::matchRequestMethods()['PATCH'])) {
            call_user_func($controllerMethod, $id);
        }
        return new static();
    }
    
    public static function delete(string $requestUri, callable $controllerMethod): static
    {
        logg($_SERVER['REQUEST_URI']);
        $id = self::parseId(self::parseRequestUri());
        $routesMatched = !is_null($id) ? self::matchRoutes(self::normalizeId($requestUri, $id)) : throw new IdNotFoundException('Identificador no existe');
        if($routesMatched && (self::matchRequestMethods()['POST'] || self::matchRequestMethods()['DELETE'])) {
            call_user_func($controllerMethod, $id);
        }
        return new static();
    }
}
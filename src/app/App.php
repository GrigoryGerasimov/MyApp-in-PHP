<?php

declare(strict_types=1);

namespace MyApp\App;

use MyApp\Core\exceptions\ServiceContainerNotFoundException;
use MyApp\Core\services\ServiceContainer;

class App
{
    private static ServiceContainer $container;
    
    public static function resolve(): ServiceContainer
    {
        if (!isset(static::$container)) {
            throw new ServiceContainerNotFoundException('Contenedor del servicio no existe');
        }
        return static::$container;
    }
    
    public static function register(ServiceContainer $container): void
    {
        static::$container = $container;
    }
    
    public static function make(string $serviceProviderClassName): mixed
    {
        return static::resolve()->getService($serviceProviderClassName);
    }
}
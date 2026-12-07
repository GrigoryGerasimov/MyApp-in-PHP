<?php

declare(strict_types=1);

namespace MyApp\Core\services;

use MyApp\Core\exceptions\ServiceProviderNotFoundException;

use function MyApp\Core\utils\isFieldPresent;

class ServiceContainer
{
    private static array $services = [];
    
    public static function getService(string $serviceProviderClassName): mixed
    {
        if (!isFieldPresent(static::$services, $serviceProviderClassName)) {
            throw new ServiceProviderNotFoundException('Proveedor del servicio no existe');
        }
        return call_user_func(static::$services[$serviceProviderClassName]);
    }
    
    public static function setService(string $serviceProviderClassName, callable $callbackFunc): void
    {
        static::$services[$serviceProviderClassName] = $callbackFunc;
    }
}
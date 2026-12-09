<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class ServiceProviderNotFoundException extends AbstractCustomException
{
    public function __construct(string $message = 'el proveedor de servicio no existe', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
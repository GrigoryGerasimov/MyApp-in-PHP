<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class ServiceContainerNotFoundException extends AbstractCustomException
{
    public function __construct(string $message = 'el contenedor de servicio no existe', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
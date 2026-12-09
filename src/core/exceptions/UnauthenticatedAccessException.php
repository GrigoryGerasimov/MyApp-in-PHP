<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class UnauthenticatedAccessException extends AbstractCustomException
{
    public function __construct(string $message = 'autentificación obligatoria', int $code = 401)
    {
        parent::__construct($message, $code);
    }
}
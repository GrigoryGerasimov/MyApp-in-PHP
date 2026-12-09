<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class IdNotFoundException extends AbstractCustomException
{
    public function __construct(string $message = 'el identificador no existe', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
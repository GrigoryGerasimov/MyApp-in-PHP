<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class UserNotFoundException extends AbstractCustomException
{
    public function __construct(string $message = 'el usuario no fue encontrado', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
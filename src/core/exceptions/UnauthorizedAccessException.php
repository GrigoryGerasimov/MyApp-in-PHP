<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class UnauthorizedAccessException extends AbstractCustomException
{
    public function __construct(string $message = 'accesso no autorizado', int $code = 403)
    {
        parent::__construct($message, $code);
    }
}
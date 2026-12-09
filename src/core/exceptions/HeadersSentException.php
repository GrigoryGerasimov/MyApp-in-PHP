<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class HeadersSentException extends AbstractCustomException
{
    public function __construct(string $message = 'los headers ya enviados', int $code = 500)
    {
        parent::__construct($message, $code);
    }
}
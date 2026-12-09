<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class DataNotFoundException extends AbstractCustomException
{
    public function __construct(string $message = 'los datos no fueron encontrados', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
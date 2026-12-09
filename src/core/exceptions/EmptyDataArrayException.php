<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class EmptyDataArrayException extends AbstractCustomException
{
    public function __construct(string $message = 'la colección de datos está vacía', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
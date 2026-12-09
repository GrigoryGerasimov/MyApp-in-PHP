<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class FileNotFoundException extends AbstractCustomException
{
    public function __construct(string $message = 'el archivo no existe', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
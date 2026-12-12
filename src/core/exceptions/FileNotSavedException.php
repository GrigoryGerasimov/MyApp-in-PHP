<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class FileNotSavedException extends AbstractCustomException
{
    public function __construct(string $message = 'el archivo no se ha guardado correctamente', int $code = 500)
    {
        parent::__construct($message, $code);
    }
}
<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class FileNotUploadedException extends AbstractCustomException
{
    public function __construct(string $message = 'el archivo no se ha subido correctamente', int $code = 500)
    {
        parent::__construct($message, $code);
    }
}
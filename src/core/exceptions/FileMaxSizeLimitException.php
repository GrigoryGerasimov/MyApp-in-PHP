<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class FileMaxSizeLimitException extends AbstractCustomException
{
    public function __construct(string $message = 'el archivo es demasiado grande', int $code = 413)
    {
        parent::__construct($message, $code);
    }
}
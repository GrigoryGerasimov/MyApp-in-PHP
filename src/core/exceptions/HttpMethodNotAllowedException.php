<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class HttpMethodNotAllowedException extends AbstractCustomException
{
    public function __construct(string $message = 'Este método HTTP no permitido', int $code = 405) {
        parent::__construct($message, $code);
    }
}
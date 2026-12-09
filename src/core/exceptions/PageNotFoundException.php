<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class PageNotFoundException extends AbstractCustomException
{
    public function __construct(string $message = 'la página no existe', int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
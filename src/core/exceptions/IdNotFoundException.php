<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class IdNotFoundException extends AbstractCustomException
{
    public function __construct(string $message, int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
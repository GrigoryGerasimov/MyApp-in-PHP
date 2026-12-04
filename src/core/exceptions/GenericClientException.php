<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class GenericClientException extends AbstractCustomException
{
    public function __construct(string $message, int $code = 400)
    {
        parent::__construct($message, $code);
    }
}
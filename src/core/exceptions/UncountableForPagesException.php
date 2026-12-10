<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions;

class UncountableForPagesException extends AbstractCustomException
{
    public function __construct(string $message = 'la entidad no se puede distribuir por páginas', int $code = 400)
    {
        parent::__construct($message, $code);
    }
}
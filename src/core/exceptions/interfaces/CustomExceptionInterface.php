<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\interfaces;

interface CustomExceptionInterface
{
    public function informUser(): never;
}
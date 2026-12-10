<?php

declare(strict_types=1);

namespace MyApp\App\models\interfaces;

interface CountableInterface
{
    public function count(\PDO $connection): array;
}
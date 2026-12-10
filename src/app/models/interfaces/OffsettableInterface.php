<?php

declare(strict_types=1);

namespace MyApp\App\models\interfaces;

interface OffsettableInterface
{
    public function offset(\PDO $connection, string|int $limit, string|int $offset): array;
}
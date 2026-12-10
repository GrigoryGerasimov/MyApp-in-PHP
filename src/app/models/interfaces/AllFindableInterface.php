<?php

declare(strict_types=1);

namespace MyApp\App\models\interfaces;

interface AllFindableInterface
{
    public function findAll(\PDO $connection): array;
}
<?php

declare(strict_types=1);

namespace MyApp\App\models\interfaces;

interface StorableInterface
{
    public function store(\PDO $connection, array $postsCollection): string;
}
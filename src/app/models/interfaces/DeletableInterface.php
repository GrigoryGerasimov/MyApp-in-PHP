<?php

declare(strict_types=1);

namespace MyApp\App\models\interfaces;

interface DeletableInterface
{
    public function delete(\PDO $connection, string $postId): int|string;
}
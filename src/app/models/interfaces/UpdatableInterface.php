<?php

declare(strict_types=1);

namespace MyApp\App\models\interfaces;

interface UpdatableInterface
{
    public function update(\PDO $connection, string $postId, array $postsCollection): int|string;
}
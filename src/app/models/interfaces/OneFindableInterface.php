<?php

declare(strict_types=1);

namespace MyApp\App\models\interfaces;

interface OneFindableInterface
{
    public function findOne(\PDO $connection, string $postId): array;
}
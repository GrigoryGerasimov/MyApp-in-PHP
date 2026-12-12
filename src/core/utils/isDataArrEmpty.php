<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function isDataArrEmpty(?array $dataArr): bool
{
    return array_all($dataArr, fn ($item) => is_string($item) ? $item === '' : (is_array($item) ? isDataArrEmpty($item) : true));
}
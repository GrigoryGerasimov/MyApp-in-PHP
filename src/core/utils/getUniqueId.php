<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function getUniqueId(): string
{
    return mb_substr(string: uniqid('id_', true), start: strpos(uniqid('id_', true), '.') + 1, encoding: 'UTF-8');
}
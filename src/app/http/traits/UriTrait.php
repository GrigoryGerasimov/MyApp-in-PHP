<?php

declare(strict_types=1);

namespace MyApp\Http\traits;

use function MyApp\Core\utils\logg;

trait UriTrait
{
    protected static function parseRequestUri(int $flag): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', $flag) ?: '/';
        return mb_trim(string: $path, characters: '/', encoding: 'UTF-8');
    }
}
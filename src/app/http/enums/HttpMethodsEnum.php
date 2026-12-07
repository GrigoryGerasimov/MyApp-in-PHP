<?php

declare(strict_types=1);

namespace MyApp\Http\enums;

use MyApp\Core\exceptions\HttpMethodNotAllowedException;
use function MyApp\Core\utils\logg;

enum HttpMethodsEnum: string
{
    case GET = 'GET';
    case POST = 'POST';
    case PUT = 'PUT';
    case PATCH = 'PATCH';
    case DELETE = 'DELETE';
    case HEAD = 'HEAD';
    case OPTIONS = 'OPTIONS';
    
    public static function getHttpRequestMethod(string $serverRequestMethod): self
    {
        $serverRequestMethod = !empty($serverRequestMethod) ? strtoupper($serverRequestMethod) : 'GET';

        return match($serverRequestMethod) {
            self::GET->value => self::GET,
            self::POST->value => self::POST,
            self::PUT->value => self::PUT,
            self::PATCH->value => self::PATCH,
            self::DELETE->value => self::DELETE,
            self::HEAD->value => self::HEAD,
            self::OPTIONS->value => self::OPTIONS,
            default => throw new HttpMethodNotAllowedException()
        };
    }
}
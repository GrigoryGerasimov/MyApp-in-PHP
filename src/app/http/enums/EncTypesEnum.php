<?php

declare(strict_types=1);

namespace MyApp\Http\enums;

enum EncTypesEnum: string
{
    case POST = 'multipart/form-data';
    case PATCH = 'application/x-www-form-urlencoded';
}
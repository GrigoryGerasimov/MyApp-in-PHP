<?php

declare(strict_types=1);

namespace MyApp\Db\enums;

enum SortOrderEnum: string
{
    case ASC = 'ASC';
    case DESC = 'DESC';
}
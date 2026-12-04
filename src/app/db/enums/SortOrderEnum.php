<?php


declare(strict_types=1);

namespace MyApp\App\app\db\enums;


error_reporting(E_ALL);

enum SortOrderEnum: string
{
    case ASC = 'ASC';
    case DESC = 'DESC';
}
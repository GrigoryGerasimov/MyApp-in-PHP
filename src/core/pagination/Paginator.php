<?php

declare(strict_types=1);

namespace MyApp\Core\pagination;

use MyApp\Http\traits\UriTrait;
use MyApp\App\models\interfaces\ModelInterface;
use MyApp\App\models\interfaces\CountableInterface;

class Paginator
{
    use UriTrait;
    
    private static self $instance;
    private static ModelInterface&CountableInterface $model;
    private static \PDO $connection;
    private static int $totalItemsCount;
    private static int $totalPagesCount;
    private const ITEMS_PER_PAGE = 4;
    
    public function __construct(ModelInterface&CountableInterface $model, \PDO $connection)
    {
        static::$model = $model;
        static::$connection = $connection;
        static::$totalItemsCount = static::getTotalItemsCount();
        static::$totalPagesCount = static::getTotalPagesCount();
    }
    
    public static function init(ModelInterface&CountableInterface $model, \PDO $connection): static
    {
        if (!isset(static::$instance)) {
            return new static($model, $connection);
        }
        return static::$instance;
    }
    
    public static function getItemsPerPage(): int
    {
        return static::ITEMS_PER_PAGE;
    }
    
    public static function getTotalItemsCount(): int
    {
        $countResult = static::$model->count(static::$connection) ?? [];
        static::$totalItemsCount = array_key_exists('count', $countResult) ? $countResult['count'] : 0;
        return static::$totalItemsCount;
    }
    
    public static function getTotalPagesCount(): int
    {
        return isset(static::$totalItemsCount) ? (int) ceil(static::$totalItemsCount / static::ITEMS_PER_PAGE) : 0;
    }
    
    public static function getCurrentPageStart()
    {
        return (static::getCurrentPage() - 1) * static::ITEMS_PER_PAGE;
    }
    
    public static function getCurrentPage(): int
    {
        $currentPageQuery = explode('=', static::parseRequestUri(PHP_URL_QUERY));
        $currentPage = $currentPageQuery[0] === 'page' ? (int) $currentPageQuery[1] : 1;
        return $currentPage < 1 ? 1 : ($currentPage > static::$totalPagesCount ? static::$totalPagesCount : $currentPage);
    }
    
    public static function isFirstPage(): bool
    {
        return static::getCurrentPage() === 1;
    }
    
    public static function isLastPage(): bool
    {
        return static::getCurrentPage() === static::$totalPagesCount;
    }
    
    public static function getBackwardScrolling(): int
    {
        return (static::getCurrentPage() - 1) > 0 ? (static::getCurrentPage() - 1) : 1;
    }
    
    public static function getForwardScrolling(): int
    {
        return (static::getCurrentPage() + 1) <= static::$totalPagesCount ? (static::getCurrentPage() + 1) : static::$totalPagesCount;
    }
}
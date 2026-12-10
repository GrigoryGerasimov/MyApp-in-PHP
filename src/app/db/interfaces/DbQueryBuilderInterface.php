<?php

declare(strict_types=1);

namespace MyApp\Db\interfaces;

use MyApp\Db\DbQueryBuilder;
use MyApp\Db\enums\SortOrderEnum;

interface DbQueryBuilderInterface
{
    public function select(array|string $input): DbQueryBuilder;
    public function count(array|string $input, bool $quotes = false): DbQueryBuilder;
    public function insert(array|string $input, array|string $data): DbQueryBuilder;
    public function update(array $input): DbQueryBuilder;
    public function delete(): DbQueryBuilder;
    public function where(array $input): DbQueryBuilder;
    public function whereAnd(array $input): DbQueryBuilder;
    public function whereOr(array $input): DbQueryBuilder;
    public function whereIn(string $input, array $range): DbQueryBuilder;
    public function whereBetween(string $input, string|int $rangeStart, string|int $rangeEnd): DbQueryBuilder;
    public function groupBy(string $input): DbQueryBuilder;
    public function orderBy(string $input, SortOrderEnum $flag = SortOrderEnum::DESC): DbQueryBuilder;
    public function limit(string|int $limit): DbQueryBuilder;
    public function offset(string|int $offset): DbQueryBuilder;
    public function buildQuery(): string;
}
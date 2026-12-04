<?php

declare(strict_types=1);

namespace MyApp\App\app\db\interfaces;

use MyApp\App\app\db\DbQueryBuilder;
use MyApp\App\app\db\enums\SortOrderEnum;

interface DbQueryBuilderInterface
{
    public function select(array|string $input): DbQueryBuilder;
    public function insert(array|string $input, array|string $data): DbQueryBuilder;
    public function update(array $input): DbQueryBuilder;
    public function delete(): DbQueryBuilder;
    public function where(array $input): DbQueryBuilder;
    public function whereAnd(array $input): DbQueryBuilder;
    public function whereOr(array $input): DbQueryBuilder;
    public function whereIn(string $input, array $range): DbQueryBuilder;
    public function whereBetween(string $input, mixed $rangeStart, mixed $rangeEnd): DbQueryBuilder;
    public function groupBy(string $input): DbQueryBuilder;
    public function orderBy(string $input, SortOrderEnum $flag = SortOrderEnum::DESC): DbQueryBuilder;
    public function buildQuery(): string;
}
<?php

declare(strict_types=1);

namespace JOOservices\LaravelRepository\Support;

use Illuminate\Http\Request;

/**
 * @phpstan-type WhereClause array{column: string, operator: string, value: mixed}
 * @phpstan-type WhereGroup array{boolean: 'and'|'or', where: list<WhereClause>, orWhere: list<WhereClause>}
 * @phpstan-type WhereInClause array{column: string, values: list<mixed>}
 * @phpstan-type WhereBetweenClause array{column: string, range: list<mixed>}
 * @phpstan-type ScopeClause array{name: string, parameters: list<mixed>}
 * @phpstan-type HasClause array{relation: string, operator: string, count: int}
 * @phpstan-type NamedFilters array<string, mixed>
 * @phpstan-type WhereHasClause array{
 *     relation: string,
 *     where: list<WhereClause>,
 *     orWhere: list<WhereClause>,
 *     whereIn: list<WhereInClause>,
 *     whereNotIn: list<WhereInClause>,
 *     whereBetween: list<WhereBetweenClause>,
 *     whereNull: list<string>,
 *     whereNotNull: list<string>
 * }
 * @phpstan-type OrderClause array{column: string, direction: string}
 * @phpstan-type QueryClauses array{
 *     where: list<WhereClause>,
 *     orWhere: list<WhereClause>,
 *     whereIn: list<WhereInClause>,
 *     whereNotIn: list<WhereInClause>,
 *     whereBetween: list<WhereBetweenClause>,
 *     whereNull: list<string>,
 *     whereNotNull: list<string>,
 *     whereGroups: list<WhereGroup>,
 *     fields: list<string>,
 *     filters: NamedFilters,
 *     scope: list<ScopeClause>,
 *     has: list<HasClause>,
 *     whereHas: list<WhereHasClause>,
 *     orWhereHas: list<WhereHasClause>,
 *     whereDoesntHave: list<WhereHasClause>,
 *     orWhereDoesntHave: list<WhereHasClause>,
 *     with: list<string>,
 *     order: list<OrderClause>
 * }
 */
final class RequestQueryParser
{
    /**
     * Parse array payload (filter/query data) into structured clauses.
     *
     * @param  array<string, mixed>  $data  Filter or query array
     * @return QueryClauses
     */
    public static function parse(array $data): array
    {
        if (isset($data['filter']) && is_array($data['filter'])) {
            $data = self::normalizeRootData($data['filter']);
        } elseif (isset($data['query']) && is_array($data['query'])) {
            $data = self::normalizeRootData($data['query']);
        }

        return [
            'where' => self::parseWhere(self::arrayValue($data, 'where')),
            'orWhere' => self::parseWhere(self::arrayValue($data, 'orWhere')),
            'whereIn' => self::parseWhereIn(self::arrayValue($data, 'whereIn')),
            'whereNotIn' => self::parseWhereIn(self::arrayValue($data, 'whereNotIn')),
            'whereBetween' => self::parseWhereBetween(self::arrayValue($data, 'whereBetween')),
            'whereNull' => self::parseWhereNull(self::arrayValue($data, 'whereNull')),
            'whereNotNull' => self::parseWhereNotNull(self::arrayValue($data, 'whereNotNull')),
            'whereGroups' => RequestQueryGroupParser::parse(self::arrayValue($data, 'whereGroups')),
            'fields' => RequestQueryProjectionParser::parseFields(self::listValue($data, 'fields')),
            'filters' => RequestQueryProjectionParser::parseFilters(self::arrayValue($data, 'filters')),
            'scope' => RequestQueryScopeParser::parse(self::listValue($data, 'scope')),
            'has' => RequestQueryHasParser::parse(self::arrayValue($data, 'has')),
            'whereHas' => RequestQueryRelationParser::parse(self::arrayValue($data, 'whereHas')),
            'orWhereHas' => RequestQueryRelationParser::parse(self::arrayValue($data, 'orWhereHas')),
            'whereDoesntHave' => RequestQueryRelationParser::parse(self::arrayValue($data, 'whereDoesntHave')),
            'orWhereDoesntHave' => RequestQueryRelationParser::parse(self::arrayValue($data, 'orWhereDoesntHave')),
            'with' => RequestQueryProjectionParser::parseWith(self::listValue($data, 'with')),
            'order' => RequestQueryProjectionParser::parseOrder(self::arrayValue($data, 'order')),
        ];
    }

    /**
     * Parse from Request (query or body). Uses input key 'filter' or 'query'.
     *
     * @return QueryClauses
     */
    public static function fromRequest(Request $request): array
    {
        $data = RequestQueryInput::resolve($request);

        if (! is_array($data)) {
            return self::emptyClauses();
        }

        return self::parse(self::normalizeRootData($data));
    }

    /**
     * @param  array<mixed, mixed>  $data
     * @return array<string, mixed>
     */
    private static function normalizeRootData(array $data): array
    {
        $normalized = [];

        foreach ($data as $key => $value) {
            if (is_string($key)) {
                $normalized[$key] = $value;
            }
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<int|string, mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return is_array($data[$key] ?? null) ? $data[$key] : [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return list<mixed>
     */
    private static function listValue(array $data, string $key): array
    {
        $value = $data[$key] ?? [];

        return is_array($value) ? array_values($value) : [$value];
    }

    /**
     * @return QueryClauses
     */
    private static function emptyClauses(): array
    {
        return [
            'where' => [],
            'orWhere' => [],
            'whereIn' => [],
            'whereNotIn' => [],
            'whereBetween' => [],
            'whereNull' => [],
            'whereNotNull' => [],
            'whereGroups' => [],
            'fields' => [],
            'filters' => [],
            'scope' => [],
            'has' => [],
            'whereHas' => [],
            'orWhereHas' => [],
            'whereDoesntHave' => [],
            'orWhereDoesntHave' => [],
            'with' => [],
            'order' => [],
        ];
    }

    /**
     * @param  array<int|string, mixed>  $items
     * @return list<WhereClause>
     */
    public static function parseWhere(array $items): array
    {
        $result = [];

        foreach ($items as $index => $item) {
            $parsed = self::parseWhereItem($index, $item);
            if ($parsed !== null) {
                $result[] = $parsed;
            }
        }

        return $result;
    }

    /**
     * @return WhereClause|null
     */
    private static function parseWhereItem(int | string $index, mixed $item): ?array
    {
        $result = null;

        if (! is_array($item)) {
            return $result;
        }

        if (isset($item['column'], $item['value']) && is_string($item['column'])) {
            $operator = $item['operator'] ?? '=';

            $result = [
                'column' => $item['column'],
                'operator' => is_string($operator) ? $operator : '=',
                'value' => $item['value'],
            ];
        } elseif (is_int($index) && count($item) >= 2) {
            $column = $item[0] ?? null;
            if (! is_string($column)) {
                return null;
            }

            $operator = is_string($item[1] ?? null) ? $item[1] : '=';
            $result = count($item) === 3
                ? [
                    'column' => $column,
                    'operator' => $operator,
                    'value' => $item[2] ?? null,
                ]
                : [
                    'column' => $column,
                    'operator' => '=',
                    'value' => $item[1] ?? null,
                ];
        }

        return $result;
    }

    /**
     * @param  array<int|string, mixed>  $items
     * @return list<WhereInClause>
     */
    public static function parseWhereIn(array $items): array
    {
        $result = [];
        foreach ($items as $item) {
            if (! is_array($item) || ! isset($item['column']) || ! is_string($item['column'])) {
                continue;
            }
            $values = $item['values'] ?? $item['value'] ?? [];
            $result[] = [
                'column' => $item['column'],
                'values' => is_array($values) ? array_values($values) : [$values],
            ];
        }

        return $result;
    }

    /**
     * @param  array<int|string, mixed>  $items
     * @return list<WhereBetweenClause>
     */
    public static function parseWhereBetween(array $items): array
    {
        $result = [];
        foreach ($items as $item) {
            if (! is_array($item) || ! isset($item['column']) || ! is_string($item['column'])) {
                continue;
            }
            $range = $item['range'] ?? $item['value'] ?? [];
            $result[] = [
                'column' => $item['column'],
                'range' => is_array($range) ? array_values($range) : [],
            ];
        }

        return $result;
    }

    /**
     * @param  array<int, string>|array<string, mixed>  $items
     * @return list<string>
     */
    public static function parseWhereNull(array $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $column = is_array($item) ? ($item['column'] ?? $item[0] ?? null) : $item;
            if (is_string($column)) {
                $result[] = $column;
            }
        }

        return $result;
    }

    /**
     * @param  array<int, string>|array<string, mixed>  $items
     * @return list<string>
     */
    public static function parseWhereNotNull(array $items): array
    {
        return self::parseWhereNull($items);
    }
}

<?php

declare(strict_types=1);

namespace JOOservices\LaravelRepository\Support;

use JOOservices\LaravelRepository\Exceptions\InvalidRequestQueryException;

/**
 * Validates the public request-query grammar in strict mode.
 *
 * @phpstan-import-type QueryClauses from RequestQueryParser
 */
final class RequestQueryValidator
{
    /**
     * @var list<string>
     */
    private const CLAUSES = [
        'where',
        'orWhere',
        'whereIn',
        'whereNotIn',
        'whereBetween',
        'whereNull',
        'whereNotNull',
        'whereGroups',
        'fields',
        'filters',
        'scope',
        'has',
        'whereHas',
        'orWhereHas',
        'whereDoesntHave',
        'orWhereDoesntHave',
        'with',
        'order',
    ];

    /**
     * @var list<string>
     */
    private const ARRAY_ONLY_CLAUSES = [
        'where',
        'orWhere',
        'whereIn',
        'whereNotIn',
        'whereBetween',
        'whereNull',
        'whereNotNull',
        'whereGroups',
        'filters',
        'has',
        'whereHas',
        'orWhereHas',
        'whereDoesntHave',
        'orWhereDoesntHave',
        'order',
    ];

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws InvalidRequestQueryException
     */
    public static function assertSupportedClauses(array $data): void
    {
        foreach ($data as $clause => $value) {
            if (! is_string($clause)) {
                continue;
            }

            if (! in_array($clause, self::CLAUSES, true)) {
                throw InvalidRequestQueryException::unsupportedClause($clause, self::CLAUSES);
            }

            if (in_array($clause, self::ARRAY_ONLY_CLAUSES, true) && ! is_array($value)) {
                throw InvalidRequestQueryException::invalidClause($clause);
            }

            if ($clause === 'whereGroups' && is_array($value)) {
                self::assertSupportedWhereGroups($value);
            }
        }
    }

    /**
     * @param  array<int|string, mixed>  $groups
     *
     * @throws InvalidRequestQueryException
     */
    private static function assertSupportedWhereGroups(array $groups): void
    {
        foreach ($groups as $group) {
            if (! is_array($group)
                || ! in_array($group['boolean'] ?? 'and', ['and', 'or'], true)
                || ! is_array($group['where'] ?? [])
                || ! is_array($group['orWhere'] ?? [])
                || array_diff(array_keys($group), ['boolean', 'where', 'orWhere']) !== []) {
                throw new InvalidRequestQueryException(
                    'Request whereGroups entries require boolean [and|or] and array where/orWhere clauses.',
                );
            }
        }
    }

    /**
     * @param  QueryClauses  $clauses
     *
     * @throws InvalidRequestQueryException
     */
    public static function assertSupportedOperators(array $clauses): void
    {
        foreach (['where', 'orWhere'] as $clause) {
            foreach ($clauses[$clause] as $where) {
                QueryOperator::assertSupported($where['operator']);
            }
        }

        foreach ($clauses['whereGroups'] as $group) {
            foreach (['where', 'orWhere'] as $clause) {
                foreach ($group[$clause] as $where) {
                    QueryOperator::assertSupported($where['operator']);
                }
            }
        }

        foreach (['whereHas', 'orWhereHas', 'whereDoesntHave', 'orWhereDoesntHave'] as $relationClause) {
            foreach ($clauses[$relationClause] as $clause) {
                foreach (['where', 'orWhere'] as $whereClause) {
                    foreach ($clause[$whereClause] as $where) {
                        QueryOperator::assertSupported($where['operator']);
                    }
                }
            }
        }
    }
}

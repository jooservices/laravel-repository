<?php

declare(strict_types=1);

namespace JOOservices\LaravelRepository\Support;

use JOOservices\LaravelRepository\Exceptions\InvalidRequestQueryException;

/**
 * Bounds parsed HTTP query clauses before they reach Eloquent.
 *
 * @phpstan-import-type QueryClauses from RequestQueryParser
 * @phpstan-import-type WhereHasClause from RequestQueryParser
 */
final class RequestQueryBudget
{
    /**
     * @param  QueryClauses  $clauses
     *
     * @throws InvalidRequestQueryException
     */
    public static function assertWithinLimits(array $clauses): void
    {
        $clauseLimit = self::positiveLimit('laravel-repository.request_query.max_clauses');
        if ($clauseLimit !== null && self::countClauses($clauses) > $clauseLimit) {
            throw new InvalidRequestQueryException(sprintf(
                'Request query exceeds the configured limit of [%d] clauses.',
                $clauseLimit,
            ));
        }

        $depthLimit = self::positiveLimit('laravel-repository.request_query.max_relation_depth');
        if ($depthLimit === null) {
            return;
        }

        foreach (['has', 'whereHas', 'orWhereHas', 'whereDoesntHave', 'orWhereDoesntHave'] as $name) {
            foreach ($clauses[$name] as $relationClause) {
                self::assertRelationDepth($relationClause['relation'], $depthLimit);
            }
        }

        foreach ($clauses['with'] as $relation) {
            self::assertRelationDepth($relation, $depthLimit);
        }
    }

    /**
     * @param  QueryClauses  $clauses
     */
    private static function countClauses(array $clauses): int
    {
        $count = 0;

        foreach ($clauses as $items) {
            $count += count($items);
        }

        $count += self::countRelationClauses($clauses['whereHas']);
        $count += self::countRelationClauses($clauses['orWhereHas']);
        $count += self::countRelationClauses($clauses['whereDoesntHave']);
        $count += self::countRelationClauses($clauses['orWhereDoesntHave']);

        foreach ($clauses['whereGroups'] as $group) {
            $count += count($group['where']) + count($group['orWhere']);
        }

        return $count;
    }

    /**
     * @param  list<WhereHasClause>  $relationClauses
     */
    private static function countRelationClauses(array $relationClauses): int
    {
        $count = 0;

        foreach ($relationClauses as $relationClause) {
            foreach ([
                'where', 'orWhere', 'whereIn', 'whereNotIn', 'whereBetween', 'whereNull', 'whereNotNull',
            ] as $nested) {
                $count += count($relationClause[$nested]);
            }
        }

        return $count;
    }

    private static function positiveLimit(string $key): ?int
    {
        $value = config($key);

        return is_int($value) && $value > 0 ? $value : null;
    }

    /**
     * @throws InvalidRequestQueryException
     */
    private static function assertRelationDepth(string $relation, int $limit): void
    {
        if (substr_count($relation, '.') + 1 > $limit) {
            throw new InvalidRequestQueryException(sprintf(
                'Relation [%s] exceeds the configured maximum depth of [%d].',
                $relation,
                $limit,
            ));
        }
    }
}

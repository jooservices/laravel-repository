<?php

declare(strict_types=1);

namespace JOOservices\LaravelRepository\Support;

/**
 * @phpstan-import-type WhereGroup from RequestQueryParser
 */
final class RequestQueryGroupParser
{
    /**
     * @param  array<int|string, mixed>  $items
     * @return list<WhereGroup>
     */
    public static function parse(array $items): array
    {
        $groups = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $requestedBoolean = $item['boolean'] ?? 'and';
            if (! is_string($requestedBoolean)) {
                continue;
            }

            $boolean = strtolower($requestedBoolean);
            if (! in_array($boolean, ['and', 'or'], true)) {
                continue;
            }

            $where = RequestQueryParser::parseWhere(is_array($item['where'] ?? null) ? $item['where'] : []);
            $orWhere = RequestQueryParser::parseWhere(is_array($item['orWhere'] ?? null) ? $item['orWhere'] : []);
            if ($where === [] && $orWhere === []) {
                continue;
            }

            $groups[] = ['boolean' => $boolean, 'where' => $where, 'orWhere' => $orWhere];
        }

        return $groups;
    }
}

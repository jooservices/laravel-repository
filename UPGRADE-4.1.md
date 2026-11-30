# Upgrade guide — 4.0.0 → 4.1.0

Version 4.1.0 adds request-query controls and broader database testing. It does
not change the public repository interfaces, the existing `api` generator
preset, or the default request-query behavior. PHP `^8.5` and Laravel 12/13
remain supported. This package has no DTO dependency.

## Update

```bash
composer require jooservices/laravel-repository:^4.1
```

Applications upgrading from `1.x` should also follow [UPGRADE-4.0.md](UPGRADE-4.0.md).

## Strict API scaffolding

For a new public endpoint, generate a repository with strict request validation
and deny-by-default allowlists:

```bash
php artisan make:repository UserRepository --model=User --preset=api-strict
```

Edit the generated `$allowedFilters`, `$allowedSorts`, `$allowedIncludes`,
`$allowedFields`, `$allowedScopes`, and `$relationFilters` properties to expose
only the names that endpoint supports. Existing repositories generated with
`--preset=api` keep their current behavior.

If you previously published repository stubs, publish them again to get the new
`repository.api-strict.stub` file. Review local stub customizations before
overwriting published files.

## New request clauses

`whereNotIn` uses the same shape as `whereIn`, at the root or inside a relation
filter:

```php
['whereNotIn' => [['column' => 'status', 'values' => ['archived']]]]
```

`whereGroups` groups `where` and `orWhere` predicates one level deep. Each group
may use `boolean: 'and'` (the default) or `boolean: 'or'` to connect it to other
request predicates:

```php
['whereGroups' => [[
    'where' => [['column' => 'status', 'value' => 'active']],
    'orWhere' => [['column' => 'name', 'value' => 'Guest']],
]]]
```

Both clauses respect existing filter allowlists and value-normalization rules.
Strict mode rejects malformed group definitions. See
[Request Query Support](docs/02-user-guide/request-query.md) for the full syntax.

## Optional query limits

Set positive integer values in `config/laravel-repository.php` to cap request
query complexity:

```php
'request_query' => [
    'strict' => false,
    'max_clauses' => 50,
    'max_relation_depth' => 3,
],
```

The clause count includes predicates inside relation filters and boolean
groups. Exceeding a configured limit raises `InvalidRequestQueryException`.
Both options default to `null` to preserve existing behavior.

## PostgreSQL pattern matching

The semantic `partial`, `beginsWith`, and `endsWith` operators now use `ILIKE`
on PostgreSQL so their case-insensitive matching agrees with the documented
behavior. This can return additional rows when callers previously relied on
PostgreSQL's case-sensitive `LIKE`. The explicit `like` operator keeps native
database behavior. Review endpoints that use the three semantic operators
before deployment.

## Verification

The release CI exercises Laravel 12 and 13, plus full MySQL and PostgreSQL
test suites. Run `composer check` locally and the application's own test suite
against its production database driver before deploying.

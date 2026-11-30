# Testing

## Test layout

- `tests/Unit`: focused unit behavior for support classes, traits, and repository internals
- `tests/Feature`: package integration flows against the Testbench application container

The default local suite uses SQLite in memory. CI also runs the full suite on
MySQL and PostgreSQL to verify SQL dialect behavior, including JSON containment.

## Commands

```bash
composer test
composer test:coverage
composer lint:phpstan
```

Coverage artifacts are written under `build/coverage` for CI upload and local inspection.

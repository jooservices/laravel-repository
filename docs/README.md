# JOOservices Laravel Repository Documentation

This documentation covers the public package surface, contributor workflow, and repository-governance policy for the JOOservices Laravel Repository package.

## What the package does

The package provides:

- `EloquentRepository` for model ownership and lazy query lifecycle
- opt-in CRUD, filtering, ordering, and request-query traits
- presets `ApiRepository` / `ReadRepository` and Artisan `make:repository`
- opt-in request-query aliases, scope definitions, aggregate include helpers,
  value-normalization rules, relation count helpers, and named query profiles
- reusable `Filter` and `Order` value objects
- `RequestQueryParser` for the implemented request clause families

Current release line: **v4.1.0** — see [UPGRADE-4.1.md](../UPGRADE-4.1.md), [UPGRADE-4.0.md](../UPGRADE-4.0.md), and
[CHANGELOG.md](../CHANGELOG.md).

## Recommended reading order

1. [Installation](./01-getting-started/installation.md)
2. [Quick Start](./01-getting-started/quick-start.md)
3. [Trait-Based Composition](./02-user-guide/trait-based-composition.md)
4. [CRUD, Filter, And Order](./02-user-guide/crud-filter-order.md)
5. [Request Query Support](./02-user-guide/request-query.md)
6. [Examples](./03-examples/README.md)
7. [Cookbook](./03-examples/cookbook.md)

## Documentation map

### Architecture

- [Project Overview](./00-architecture/01-project-overview.md)
- [Repository Structure](./00-architecture/02-repository-structure.md)
- [Data Flow](./00-architecture/03-data-flow.md)

### Getting started

- [Installation](./01-getting-started/installation.md)
- [Quick Start](./01-getting-started/quick-start.md)

### User guide

- [Trait-Based Composition](./02-user-guide/trait-based-composition.md)
- [CRUD, Filter, And Order](./02-user-guide/crud-filter-order.md)
- [Request Query Support](./02-user-guide/request-query.md)

### Examples

- [Repository Examples](./03-examples/README.md)
- [Cookbook](./03-examples/cookbook.md)

### Development

- [Setup](./04-development/setup.md)
- [Coding Standards](./04-development/coding-standards.md)
- [Testing](./04-development/testing.md)
- [CI/CD](./04-development/ci-cd.md)
- [Release Process](./04-development/release-process.md)
- [Contributing](./04-development/contributing.md)
- [AI Skills](./04-development/ai-skills.md)

### Maintenance

- [Risks, Legacy, And Gaps](./05-maintenance/risks-legacy-and-gaps.md)
- [Competitive Comparison And Roadmap](./05-maintenance/competitive-comparison-and-roadmap.md)

## Compatibility pages

- [Legacy architecture page](./architecture.md)
- [Legacy process flow page](./process-flow.md)
- [Legacy usage guide](./usage-guide.md)

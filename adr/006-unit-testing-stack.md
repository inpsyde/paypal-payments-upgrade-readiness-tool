# ADR-006: PHPUnit 9 + Brain\Monkey + Mockery

## Context

Tests run outside WordPress. We need to stub WP functions/actions/filters and mock collaborators without booting a real WP environment. PHPUnit 10 requires PHP 8.1+, which conflicts with [ADR-001](001-php-7-4.md).

## Decision

- Runner: PHPUnit `^9.0` (`phpunit.xml.dist`).
- WP stubs: `brain/monkey ^2.6` (Patchwork-based).
- Mocks: Mockery (bundled transitively via Brain Monkey) + `MockeryPHPUnitIntegration`.
- Base class: `tests/phpunit/src/AbstractTestCase.php` — every test extends it.
- Suites: `tests/phpunit/Unit`, `tests/phpunit/Functional`.

Run via `npm run tests` or `npm run tests:no-cov`.

## Consequences

- New tests extend `AbstractTestCase` under `tests/phpunit/Unit/<Module>/...Test.php`.
- Patchwork must load before code under test — hence the explicit require in `bootstrap.php`.
- PHPUnit 10 can be adopted once PHP 7.4 support is dropped.

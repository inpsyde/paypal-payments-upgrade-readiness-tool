# ADR-008: CI via inpsyde/reusable-workflows

## Context

Bespoke CI per plugin duplicates work. Centralising QA and distribution gives the org a single upgrade path.

## Decision

Every workflow in `.github/workflows/` is a thin caller of `inpsyde/reusable-workflows/.github/workflows/*@main`:

| Local file                               | Reusable workflow                         | Trigger                                |
|------------------------------------------|-------------------------------------------|----------------------------------------|
| `quality-assurance-php.yml`              | lint + coding-standards + static-analysis | PR touching PHP/composer/phpcs/phpstan |
| `quality-assurance-php-unit-testing.yml` | tests-unit-php                            | PR touching PHP/composer/phpunit       |
| `lint-docs.yml`                          | wp-scripts-lint (md-docs)                 | PR touching `README.md`/`docs/**/*.md` |
| `build-and-distribute.yml`               | build-and-distribute                      | push to `dev/**`, manual               |

## Consequences

- Workflow upgrades land org-wide by bumping `@main`.
- Local repo can't override pipeline semantics — file issues against `inpsyde/reusable-workflows`.

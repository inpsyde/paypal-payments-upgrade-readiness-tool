# ADR index

Open the linked file for the full record (context, decision, consequences).

## Foundations

- [001-php-7-4](001-php-7-4.md): PHP 7.4 is the minimum runtime, enforced by PHPCS, DDEV, composer, and the CI matrix.
- [002-inpsyde-modularity](002-inpsyde-modularity.md): `inpsyde/modularity ^1.7` provides the DI container and bootstrap lifecycle.
- [003-fqcn-service-ids](003-fqcn-service-ids.md): Service IDs use the `::class` constant so IDE renames carry through the container.

## Tooling

- [004-coding-standard-syde](004-coding-standard-syde.md): PHPCS extends `Syde-Extra` with project-specific scope.
- [005-phpstan-level-8](005-phpstan-level-8.md): PHPStan level 8 with WordPress stubs (`treatPhpDocTypesAsCertain: false`).
- [006-unit-testing-stack](006-unit-testing-stack.md): PHPUnit 9 + Brain\Monkey + Mockery; tests extend `AbstractTestCase`.
- [007-local-env-ddev](007-local-env-ddev.md): DDEV is the local environment; `@wordpress/env` is the secondary option.
- [008-ci-reusable-workflows](008-ci-reusable-workflows.md): CI workflows are thin callers of `inpsyde/reusable-workflows@main`.
- [009-distribution-branches](009-distribution-branches.md): Builds trigger on `dev/**` branches; the branch name carries to the artifact.
- [010-docblock-policy](010-docblock-policy.md): Default no docblock; opt in for non-obvious contracts, ADR pointers, or disambiguation.

## Domain

- [011-naming-conventions](011-naming-conventions.md): Hook/filter prefix `paypal_payments_upgrade_`; DB option prefix `paypal-ppcp-upgrade-`. _(pending PM confirmation)_
- [012-high-cohesion-low-coupling](012-high-cohesion-low-coupling.md): HC/LC is the primary design lens; surface the trade-off explicitly before every architectural decision.

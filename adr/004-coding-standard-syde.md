# ADR-004: PHPCS with the Syde-Extra ruleset

## Context

We need a uniform coding standard covering WordPress, modern PHP, and Syde-specific quality rules.

## Decision

`phpcs.xml.dist` extends `Syde-Extra`. Notable additions:

- `Syde.ControlStructures.DisallowElse` everywhere except `*/templates/*`.
- `Syde-Templates` ruleset applied inside `*/templates/*`.
- `Syde.Functions.FunctionLength` exempt under `*/tests/*`.
- `SlevomatCodingStandard.Files.TypeNameMatchesFileName` configured with the project's PSR-4 roots.
- Scope: `./src`, `./index.php`, `./tests`.

Run via `npm run phpcs` (lint) or `npm run phpcs:fix` (auto-fix).

## Consequences

- File and class names must match per PSR-4.
- No `else` outside `templates/`.

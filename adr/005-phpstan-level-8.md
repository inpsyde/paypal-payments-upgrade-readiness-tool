# ADR-005: PHPStan level 8 with WordPress stubs

## Context

We want maximum type safety on a codebase that calls into untyped WordPress globals.

## Decision

`phpstan.neon.dist`:

```neon
parameters:
  level: 8
  scanFiles:
    - vendor/inpsyde/wp-stubs-versions/latest.php
  paths: [./src, ./index.php, ./tests]
  treatPhpDocTypesAsCertain: false
```

Extensions: `phpstan-deprecation-rules`, `phpstan-mockery`. Run via `npm run phpstan`.

## Consequences

- WP stubs follow `dev-latest` — new WP releases pulled automatically.
- Docblock assertions are validated, not trusted.

# Scripts

Recurring commands for daily development.

> **Run `npm` inside DDEV.** Every command below uses the `ddev` prefix so `node`, `npm`, and the toolchain execute inside the container rather than on the host machine. This isolates project dependencies and contains the blast radius if a malicious package ever lands in `node_modules`, keeping the host clean.

## Xdebug

By default, xdebug is disabled in DDEV. Enable it via `ddev xdebug on` (no restart needed, can be enabled at any point).

## Run WP-CLI commands

WP CLI is installed and configured inside DDEV:

```shell
# Run WP CLI from the host machine:
ddev wp user list

# Enter the Docker container and use WP CLI:
ddev exec bash
> wp user list
```

## Linting

```shell
# Run all linters (Markdown, PHPCS, PHPStan)
ddev npm run lint

# Auto-fix all fixable issues
ddev npm run lint:fix
```

Individual linters can be run separately if needed:

```shell
ddev npm run lint:md
ddev npm run phpcs
ddev npm run phpstan
```

## Unit tests

```shell
# Run tests with coverage report
ddev npm run tests

# Run tests without coverage (faster, use during development)
ddev npm run tests:no-cov
```

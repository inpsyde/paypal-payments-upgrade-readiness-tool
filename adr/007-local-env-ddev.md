# ADR-007: DDEV as the local development environment

## Context

We want a reproducible local env mirroring production (nginx-fpm, MariaDB) with identical PHP/Node versions for every contributor, plus built-in WP-CLI and Xdebug toggling.

## Decision

`.ddev/config.yaml`:

- Project: `wc-pp-upgrade` → `https://wc-pp-upgrade.ddev.site`.
- Stack: nginx-fpm, PHP 8.1, Node 22, MariaDB 11.8.
- Docroot: `.ddev/wordpress`; plugin mounted via `.ddev/docker-compose.wp-plugin.yaml`.
- Post-start hook runs `.ddev/commands/setup.sh` — downloads WP, installs core, activates WC + WCPP.
- Xdebug off by default (`ddev xdebug on` to toggle).

`@wordpress/env` (`.wp-env.json`, WP 6.9, PHP 7.4) is retained as a secondary option.

## Consequences

- Contributors need DDEV + a hardlinked packagist token (see `docs/setup.md`).
- All commands assume the `ddev` prefix.

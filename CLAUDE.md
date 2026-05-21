# CLAUDE.md

Standalone WordPress wizard plugin (PayPal Payments Upgrade Readiness Tool) that guides merchants through upgrading from legacy PayPal integrations (WPS, PPEC, PayPal Pro) to WooCommerce PayPal Payments (REST API).

## Rules

- **Never auto-commit.** Make edits and stop. The user creates commits themselves.

## References

- Local dev: `ddev start` then `ddev orchestrate` (first run only). DDEV provides PHP 8.1, which is required by the dev toolchain (PHPUnit, PHPCS) even though production supports PHP 7.4+.
- Lint and test: `npm run check`.

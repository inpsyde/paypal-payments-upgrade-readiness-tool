# PayPal Payments Upgrade Readiness Tool

Companion plugin for [WooCommerce PayPal Payments](https://woocommerce.com/products/woocommerce-paypal-payments/). Guides merchants through upgrading from legacy PayPal integrations (WPS, PPEC, PayPal Pro) to the REST API-based WooCommerce PayPal Payments.

| Aspect     | Value                                |
|------------|--------------------------------------|
| PHP        | 7.2+ (production) / 8.1+ (development) |
| Local env  | [DDEV](https://ddev.com/)            |
| Code style | Syde-Extra (PHPCS) + PHPStan level 8 |
| JS / CSS   | None - pure back-end plugin          |

## Install

Install on a WordPress site running WooCommerce + WooCommerce PayPal Payments, then activate. No further configuration.

## Develop

Start with the docs in [`docs/`](docs/):

- [`local-development.md`](docs/local-development.md) - dev docs index + project details
- [`setup.md`](docs/setup.md) - one-time setup (DDEV, Composer auth, PhpStorm)
- [`scripts.md`](docs/scripts.md) - daily commands (lint, tests, WP-CLI, Xdebug)

Architecture decisions live in [`adr/`](adr/CLAUDE.md), numbered in dependency order.

## License

GPL v2 or later - see [LICENSE](./LICENSE). Feedback, bug reports, and pull requests welcome.

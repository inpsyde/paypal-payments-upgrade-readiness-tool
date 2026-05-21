# ADR-011: Hook and option naming conventions

## Context

The main `woocommerce-paypal-payments` plugin uses `woocommerce_paypal_payments_` for actions and filters, and `woocommerce-ppcp-` for DB option keys. This companion plugin needs prefixes that are unmistakably its own while staying aligned with the host's convention.

## Decision

> **Status: pending** — final naming is not yet confirmed by the PM. Prefixes below are working defaults and will be updated when settled.

- Actions and filters: prefix `paypal_payments_upgrade_`.
- Database option keys: prefix `paypal-ppcp-upgrade-`.

Hooks and options owned by the host plugin keep their original names; the convention applies only to identifiers this plugin defines.

## Consequences

- A consistent prefix prevents collisions with the host plugin and other extensions.
- Update this ADR and all usages atomically when the prefix is finalised.

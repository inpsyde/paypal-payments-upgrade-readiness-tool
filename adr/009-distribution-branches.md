# ADR-009: Distribution triggers on `dev/**` branches

## Context

We need predictable builds without manual scripts. Builds must include the installed `vendor/` directory, which is not committed.

The trigger pattern mirrors the main `woocommerce-paypal-payments` repository so contributors moving between the two find the same flow.

## Decision

`.github/workflows/build-and-distribute.yml` triggers on `push` to any branch matching `dev/**` (e.g. `dev/alpha`, `dev/1.0`), plus `workflow_dispatch` with an optional `PACKAGE_VERSION`. Delegates to `inpsyde/reusable-workflows/.github/workflows/build-and-distribute.yml@main`.

Inputs passed to the reusable workflow:

- `PACKAGE_VERSION` — forwarded from the dispatch input
- `NODE_VERSION: 22` — pinned to match the DDEV environment
- `PHP_TOOLS: 'wp-cli'`

Concurrency: one in-flight build per (workflow, ref).

## Consequences

- Cutting a build = `git push origin <branch>:dev/<name>`. The branch name carries through to the published artifact.
- Built artifact is published by the reusable workflow — the local repo never holds it.

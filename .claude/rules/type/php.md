---
paths: 
  - "*.php"
---

# PHP file conventions

- `declare(strict_types=1);` is mandatory at the top of every PHP file.
- PSR-4 namespace: `WooCommerce\PayPalCommerce\UpgradeReadinessTool\` → `src/`. Class name must match file name (slevomat sniff enforces it).
- PHP 7.4 is the minimum runtime — readonly properties, enums, first-class callable syntax, `never`, intersection types, and constructor promotion are not available. See [ADR-001](/adr/001-php-7-4.md).
- No `else` outside `*/templates/*` (Syde-Extra rule). Prefer early returns.
- Functions/methods have a length cap (Syde-Extra, exempt under `*/tests/*`). Extract before exceeding it.
- PHPStan runs at level 8 with `treatPhpDocTypesAsCertain: false` — type everything, do not lean on docblocks. See [ADR-005](/adr/005-phpstan-level-8.md).
- Default to no docblock. Add one only to capture a non-obvious contract a signature cannot express (filter hook signatures, ADR-pinned shapes), to point at an ADR, or to disambiguate methods with similar signatures and different semantics. See [ADR-010](/adr/010-docblock-policy.md).
- Comments stay evergreen: describe the code as it stands. Transient references (PR numbers, ticket IDs, "fix later in step N") live in commits and PRs.
- Use 4-space indentation. LF line endings.

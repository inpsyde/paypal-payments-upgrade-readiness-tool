# ADR-010: Comment policy

## Context

Strict scalar and return types, and PHPStan level 8 (with `treatPhpDocTypesAsCertain: false`) already encode most of what a docblock could state. Adding a docblock to every class and public method largely restates the signature and adds noise.

## Decision

Default to no docblock. Add one only when it captures something the code itself cannot:

1. A non-obvious contract a signature cannot express (filter hook signatures, ADR-pinned `__invoke` shapes).
2. A pointer to the ADR that owns the rationale for the class.
3. Disambiguation between methods with similar signatures and different semantics.

Docblocks for empty skeleton methods are deferred to the implementation step; document alongside the body.

All code comments stay evergreen, whether docblocks or inline. They describe the code as it stands. Transient references (PR numbers, ticket IDs, "fixed in PR #123") belong in commit messages and PR descriptions.

## Consequences

- Reviewers can flag both missing docblocks at contract boundaries and unnecessary docblocks elsewhere.
- Skeletons stay clean during scaffolding; docblocks land with the code they describe.
- PHPStan-relevant array-shape annotations (e.g. `@param array<string, mixed>`) remain, since signatures cannot express them.

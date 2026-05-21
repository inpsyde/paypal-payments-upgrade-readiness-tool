# ADR-003: FQCN service identifiers in the DI container

## Context

Magic-string service IDs are typo-prone and opaque to IDEs and static analysers.

## Decision

Service IDs and `$container->get()` calls use the `::class` constant of the service's primary type:

```php
Config::class => static fn (): Config => new Config()
```

## Consequences

- IDE renames carry through container keys.
- If two services share an interface, the second must key on the concrete class.

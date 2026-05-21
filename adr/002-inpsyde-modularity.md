# ADR-002: Inpsyde Modularity for plugin bootstrap

## Context

We want a typed DI container and a defined bootstrap lifecycle, not WordPress's global-functions-and-hooks pattern.

## Decision

`inpsyde/modularity ^1.7` is the only runtime PHP dependency. Plugin uses:

- `Package::new(PluginProperties::new(__FILE__))` for the app instance.
- `ServiceModule` for PSR-11 service factories.
- `ExecutableModule` + `ModuleClassNameIdTrait` for behaviour attachment.
- `Psr\Container\ContainerInterface` everywhere services are resolved. Inside `run()`, every collaborator comes from `$container->get(::class)`; `new` and static method calls on collaborator classes are not used at this boundary.

Boot happens in `index.php#initialize()` on `plugins_loaded`.

## Consequences

- Services are lazy factories — unused services cost nothing at runtime.
- New modules conform to the `services()` + `run()` shape.

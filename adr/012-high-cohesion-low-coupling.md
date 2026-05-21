# ADR-012: High cohesion, low coupling

## Context

The plugin's module boundaries hold only if individual design decisions respect them.

## Decision

High cohesion and low coupling is the primary lens for architectural trade-offs.

- Passing a value as an argument is not coupling; injecting a dependency solely to read one value usually is.
- Orchestrating classes (modules, `run()` methods) wire values together. The wired classes stay generic.
- When multiple design options exist, surface the HC/LC trade-off explicitly before deciding.

## Consequences

A class that reaches across module boundaries for a single value is a signal to refactor.

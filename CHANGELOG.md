# CHANGELOG

## v7.0.0

### New Requirements

- PHP 8.4+

### New features

- Added `LazyListener` (implementing `ICanBoogie\Event\ListenerWrapper`) so `ServiceFactory::event_collection()` exposes the resolved `[ $service, $method ]` callable to `EventProfiler` instead of an opaque closure.
- Added `EventServerTimingProvider`, registered by the package through its `app` config fragment, which adds the `event` metric to the `Server-Timing` header when the feature is enabled by `icanboogie/icanboogie`.
- Added `ListenerCompilerPass` (registered via `config/container.php`) and `ServiceFactory::event_collection()`, tagging `#[Listener]` services with `event.listener` and resolving `ListenerReference` entries from a `ServiceLocator` sub-container so listeners can remain private services.

### Deprecated Features

None

### Backward Incompatible Changes

- Removed `ICanBoogie\Binding\Event\ConfigBuilder`; `event` fragments now receive `ICanBoogie\Event\ConfigBuilder`, which
  implements `ICanBoogie\Config\Builder`.

### Other Changes

- Updated the README: config fragment location, `attach()` vs `attach_to()` and events with a sender, `#[Listener]`, listeners that are services, how to read `event:list`, and troubleshooting.



## v6.0.0

### New Requirements

- PHP 8.2+

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

None

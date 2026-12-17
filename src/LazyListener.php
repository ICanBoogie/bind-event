<?php

namespace ICanBoogie\Binding\Event;

use ICanBoogie\Event;
use ICanBoogie\Event\ListenerReference;
use ICanBoogie\Event\ListenerWrapper;
use LogicException;
use Psr\Container\ContainerInterface;

use function assert;
use function is_callable;
use function is_object;

/**
 * Defers resolving a {@see ListenerReference} until the event fires, then exposes the resolved callable
 * via {@see ListenerWrapper::unwrap()} for profiling.
 */
final class LazyListener implements ListenerWrapper
{
    /**
     * @var ?callable(Event, ?object): void
     */
    private mixed $resolved = null;

    public function __construct(
        private readonly ContainerInterface $listeners,
        private readonly ListenerReference $reference,
    ) {
    }

    public function __invoke(Event $event, ?object $sender = null): void
    {
        $callable = $this->resolved ??= $this->resolve();
        $callable($event, $sender);
    }

    public function unwrap(): ?callable
    {
        return $this->resolved;
    }

    /**
     * @return callable(Event, ?object): void
     */
    private function resolve(): callable
    {
        $service = $this->listeners->get($this->reference->id);

        if (!is_object($service)) {
            throw new LogicException("Unable to obtain listener: {$this->reference->id}");
        }

        $callable = [ $service, $this->reference->method ];
        assert(is_callable($callable));

        /** @var callable(Event, ?object): void $callable */
        return $callable;
    }
}

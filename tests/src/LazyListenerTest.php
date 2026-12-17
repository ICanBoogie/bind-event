<?php

namespace Test\ICanBoogie\Binding\Event;

use ICanBoogie\Binding\Event\LazyListener;
use ICanBoogie\Binding\Event\ServiceFactory;
use ICanBoogie\Event\Config;
use ICanBoogie\Event\ListenerReference;
use ICanBoogie\EventProfiler;
use LogicException;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Test\ICanBoogie\Binding\Event\Acme\SampleEvent;

final class LazyListenerTest extends TestCase
{
    public function test_unwrap_returns_resolved_callable_after_invocation(): void
    {
        $service = new class () {
            public bool $called = false;

            public function on_sample(SampleEvent $event): void
            {
                $this->called = true;
            }
        };

        $container = $this->container_with([ 'my_listener' => $service ]);
        $events = ServiceFactory::event_collection(
            new Config([ SampleEvent::class => [ new ListenerReference('my_listener', 'on_sample') ] ]),
            $container,
        );

        EventProfiler::reset_calls();
        $events->emit(new SampleEvent());

        $actual = iterator_to_array(EventProfiler::iter_calls());

        $this->assertTrue($service->called);
        $this->assertCount(1, $actual);
        $this->assertSame([ $service, 'on_sample' ], $actual[0]->listener);
    }

    public function test_unwrap_is_null_before_invocation(): void
    {
        $container = $this->container_with([]);
        $listener = new LazyListener($container, new ListenerReference('missing'));

        $actual = $listener->unwrap();

        $this->assertNull($actual);
    }

    public function test_throws_when_resolved_value_is_not_an_object(): void
    {
        $container = $this->container_with([ 'not_an_object' => 'string' ]);
        $listener = new LazyListener($container, new ListenerReference('not_an_object'));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage("Unable to obtain listener: not_an_object");

        $listener(new SampleEvent());
    }

    /**
     * @param array<string, mixed> $services
     */
    private function container_with(array $services): ContainerInterface
    {
        return new class ($services) implements ContainerInterface {
            /**
             * @param array<string, mixed> $services
             */
            public function __construct(
                private readonly array $services,
            ) {
            }

            public function get(string $id): mixed
            {
                return $this->services[$id] ?? throw new LogicException("Missing: $id");
            }

            public function has(string $id): bool
            {
                return isset($this->services[$id]);
            }
        };
    }
}

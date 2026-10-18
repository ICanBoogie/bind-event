<?php

namespace Test\ICanBoogie\Binding\Event;

use ICanBoogie\AppConfig;
use ICanBoogie\Binding\Event\EventServerTimingProvider;
use ICanBoogie\EventProfiler;
use ICanBoogie\HTTP\Headers\ServerTiming;
use PHPUnit\Framework\TestCase;

use function ICanBoogie\app;
use function iterator_count;
use function microtime;

final class EventServerTimingProviderTest extends TestCase
{
    protected function setUp(): void
    {
        EventProfiler::reset_calls();
        EventProfiler::reset_unused();
    }

    protected function tearDown(): void
    {
        EventProfiler::reset_calls();
        EventProfiler::reset_unused();
    }

    public function test_provider_is_registered_by_the_package(): void
    {
        $config = app()->config_for_class(AppConfig::class);

        $this->assertContains(EventServerTimingProvider::class, $config->server_timing_providers);
    }

    public function test_provider_is_a_public_service(): void
    {
        $actual = app()->service_for_class(EventServerTimingProvider::class);

        $this->assertInstanceOf(EventServerTimingProvider::class, $actual);
    }

    public function test_adds_nothing_without_data(): void
    {
        $timing = new ServerTiming();

        new EventServerTimingProvider()->alter($timing);

        $this->assertSame([], $timing->metrics);
    }

    public function test_duration_is_in_milliseconds(): void
    {
        EventProfiler::add_call('a', fn() => null, microtime(true) - 0.05);
        $timing = new ServerTiming();

        new EventServerTimingProvider()->alter($timing);

        $this->assertCount(1, $timing->metrics);
        $metric = $timing->metrics[0];
        $this->assertSame('event', $metric->name);
        $this->assertNotNull($metric->duration);
        $this->assertGreaterThanOrEqual(50.0, $metric->duration);
        $this->assertLessThan(500.0, $metric->duration);
    }

    public function test_nested_calls_are_counted_once(): void
    {
        $now = microtime(true);

        // The inner call is recorded first, because records are added when the work ends.
        EventProfiler::add_call('inner', fn() => null, $now - 0.04);
        EventProfiler::add_call('outer', fn() => null, $now - 0.05);
        $timing = new ServerTiming();

        new EventServerTimingProvider()->alter($timing);

        $duration = $timing->metrics[0]->duration;
        $this->assertNotNull($duration);
        $this->assertGreaterThanOrEqual(50.0, $duration);
        $this->assertLessThan(85.0, $duration, "The nested call must not be added to the outer one.");
    }

    public function test_description_counts_distinct_types_and_calls(): void
    {
        $now = microtime(true);

        EventProfiler::add_call('a', fn() => null, $now);
        EventProfiler::add_call('a', fn() => null, $now);
        EventProfiler::add_call('b', fn() => null, $now);
        EventProfiler::add_unused('c');
        EventProfiler::add_unused('c');
        EventProfiler::add_unused('d');
        $timing = new ServerTiming();

        new EventServerTimingProvider()->alter($timing);

        $this->assertCount(1, $timing->metrics);
        $this->assertSame("2 used, 2 unused, 3 calls", $timing->metrics[0]->description);
    }

    public function test_unused_events_alone_are_reported(): void
    {
        EventProfiler::add_unused('c');
        $timing = new ServerTiming();

        new EventServerTimingProvider()->alter($timing);

        $metric = $timing->metrics[0];
        $this->assertSame(0.0, $metric->duration);
        $this->assertSame("0 used, 1 unused, 0 calls", $metric->description);
    }

    public function test_no_event_is_emitted_to_produce_the_header(): void
    {
        EventProfiler::add_call('a', fn() => null, microtime(true));
        EventProfiler::add_unused('b');

        new EventServerTimingProvider()->alter(new ServerTiming());

        $this->assertSame(1, iterator_count(EventProfiler::iter_calls()));
        $this->assertSame(1, iterator_count(EventProfiler::iter_unused()));
    }
}

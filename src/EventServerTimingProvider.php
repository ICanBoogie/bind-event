<?php

namespace ICanBoogie\Binding\Event;

use ICanBoogie\EventProfiler;
use ICanBoogie\HTTP\Headers\ServerTiming;
use ICanBoogie\ServerTimingProvider;
use ICanBoogie\ServerTimingProvider\Intervals;

use function count;

/**
 * Adds the `event` metric, the time spent in event listeners.
 *
 * The description reports the number of event types that were used (at least one listener call), the
 * number of event types that were emitted with no listener, and the number of listener calls.
 */
final class EventServerTimingProvider implements ServerTimingProvider
{
    #[\Override]
    public function alter(ServerTiming $timing): void
    {
        $intervals = [];
        $used = [];
        $calls = 0;

        foreach (EventProfiler::iter_calls() as $record) {
            $intervals[] = [ $record->time, $record->duration ];
            $used[$record->type] = true;
            $calls++;
        }

        $unused = [];

        foreach (EventProfiler::iter_unused() as $record) {
            $unused[$record->type] = true;
        }

        if (!$calls && !$unused) {
            return;
        }

        $timing->add(
            name: 'event',
            duration: Intervals::union_length($intervals) * 1000,
            description: count($used) . " used, " . count($unused) . " unused, $calls calls"
        );
    }
}

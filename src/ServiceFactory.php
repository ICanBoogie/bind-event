<?php

namespace ICanBoogie\Binding\Event;

use ICanBoogie\Event\Config;
use ICanBoogie\Event\ListenerReference;
use ICanBoogie\EventCollection;
use Psr\Container\ContainerInterface;

/**
 * Creates services from the event {@see Config}.
 */
final class ServiceFactory
{
    public static function event_collection(Config $config, ContainerInterface $listeners): EventCollection
    {
        $resolved = [];

        foreach ($config->listeners as $type => $type_listeners) {
            foreach ($type_listeners as $listener) {
                if ($listener instanceof ListenerReference) {
                    $listener = new LazyListener($listeners, $listener);
                }

                $resolved[$type][] = $listener;
            }
        }

        return new EventCollection(new Config($resolved));
    }
}

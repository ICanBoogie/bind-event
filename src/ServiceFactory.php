<?php

namespace ICanBoogie\Binding\Event;

use ICanBoogie\Event;
use ICanBoogie\Event\Config;
use ICanBoogie\Event\ListenerReference;
use ICanBoogie\EventCollection;
use LogicException;
use Psr\Container\ContainerInterface;

use function is_object;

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
                    $listener = static function (Event $event, ?object $sender = null) use ($listeners, $listener): void {
                        $service = $listeners->get($listener->id);

                        if (!is_object($service)) {
                            throw new LogicException("Unable to obtain listener: {$listener->id}");
                        }

                        $service->{$listener->method}($event, $sender);
                    };
                }

                $resolved[$type][] = $listener;
            }
        }

        return new EventCollection(new Config($resolved));
    }
}

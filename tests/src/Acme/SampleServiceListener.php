<?php

namespace Test\ICanBoogie\Binding\Event\Acme;

use ICanBoogie\Event\Listener;

final readonly class SampleServiceListener
{
    public function __construct(
        private SampleServiceDependency $dependency,
    ) {
    }

    #[Listener]
    public function __invoke(SampleServiceEvent $event): void
    {
        $event->result = $this->dependency->greeting();
    }
}

<?php

namespace Test\ICanBoogie\Binding\Event\Acme;

use ICanBoogie\Event;

final class SampleServiceEvent extends Event
{
    public string $result = '';
}

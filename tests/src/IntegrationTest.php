<?php

namespace Test\ICanBoogie\Binding\Event;

use PHPUnit\Framework\TestCase;
use Test\ICanBoogie\Binding\Event\Acme\SampleEvent;
use Test\ICanBoogie\Binding\Event\Acme\SampleServiceEvent;

use function ICanBoogie\emit;

final class IntegrationTest extends TestCase
{
    public function test_event(): void
    {
        $ev = emit(new SampleEvent());

        $this->assertEquals("Hello world!", $ev->result);
    }

    public function test_private_service_listener(): void
    {
        $ev = emit(new SampleServiceEvent());

        $this->assertEquals("Hello from private service!", $ev->result);
    }
}

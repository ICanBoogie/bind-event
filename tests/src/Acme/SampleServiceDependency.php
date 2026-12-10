<?php

namespace Test\ICanBoogie\Binding\Event\Acme;

final readonly class SampleServiceDependency
{
    public function greeting(): string
    {
        return 'Hello from private service!';
    }
}

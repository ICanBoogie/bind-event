<?php

namespace ICanBoogie;

use ICanBoogie\Binding\Event\EventServerTimingProvider;

return fn(AppConfigBuilder $config) => $config
    ->add_server_timing_provider(EventServerTimingProvider::class);

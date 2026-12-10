<?php

use ICanBoogie\Binding\Event\ListenerCompilerPass;
use ICanBoogie\Binding\SymfonyDependencyInjection\ConfigBuilder;

return fn(ConfigBuilder $config) => $config
    ->add_compiler_pass(ListenerCompilerPass::class);

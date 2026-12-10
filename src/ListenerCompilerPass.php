<?php

namespace ICanBoogie\Binding\Event;

use ICanBoogie\Event\Listener;
use olvlvl\ComposerAttributeCollector\Attributes;
use ReflectionMethod;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

use function class_exists;

/**
 * Tags event listeners found through {@see Listener} attributes with `event.listener`, registering
 * autowired definitions for classes that are not yet in the container.
 */
final class ListenerCompilerPass implements CompilerPassInterface
{
    public const string TAG = 'event.listener';

    public function process(ContainerBuilder $container): void
    {
        if (!class_exists(Attributes::class)) {
            return;
        }

        foreach (Attributes::findTargetMethods(Listener::class) as $target) {
            $method = new ReflectionMethod($target->class, $target->name);

            if ($method->isStatic()) {
                continue;
            }

            $id = $target->attribute->ref ?? $target->class;

            if ($target->attribute->ref === null && !$container->has($id)) {
                $definition = new Definition($target->class);
                $definition->setAutowired(true);

                $container->setDefinition($id, $definition);
            }

            if ($container->has($id)) {
                $definition = $container->findDefinition($id);

                if (!$definition->hasTag(self::TAG)) {
                    $definition->addTag(self::TAG);
                }
            }
        }
    }
}

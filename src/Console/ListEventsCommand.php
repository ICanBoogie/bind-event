<?php

namespace ICanBoogie\Binding\Event\Console;

use ICanBoogie\Console\CallableDisplayName;
use ICanBoogie\Event\Config;
use ICanBoogie\Event\ListenerReference;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: "event:list",
    description: "List event listeners",
    aliases: [ "events" ]
)]
final class ListEventsCommand extends Command
{
    public function __construct(
        private readonly Config $config,
        private readonly string $style,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $rows = [];

        foreach ($this->config->listeners as $event => $callbacks) {
            foreach ($callbacks as $callback) {
                $rows[] = [
                    $event,
                    $callback instanceof ListenerReference
                        ? "(ref) {$callback->id}::{$callback->method}"
                        : CallableDisplayName::from($callback),
                ];
            }
        }

        $table = new Table($output);
        $table->setHeaders([ 'Event', 'Callback' ]);
        $table->setRows($rows);
        $table->setStyle($this->style);
        $table->render();

        return Command::SUCCESS;
    }
}

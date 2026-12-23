<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use Closure;
use EugeneErg\AssertConsole\Attributes\Command;
use EugeneErg\AssertConsole\Output;

#[Command('categories:rebuild', 'Builds the tree of categories again')]
final readonly class RebuildTree
{
    /** @param Closure(object): void $told */
    public function __construct(private Closure $told) {}

    public function __invoke(RebuildArguments $arguments, Output $output): void
    {
        ($this->told)($arguments);
        $output->line('Done.');
    }
}

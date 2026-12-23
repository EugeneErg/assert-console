<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use Closure;
use EugeneErg\AssertConsole\Attributes\Command;
use EugeneErg\AssertConsole\Output;

#[Command('books:import')]
final readonly class ImportBooks
{
    /** @param Closure(object): void $told */
    public function __construct(private Closure $told) {}

    public function __invoke(Output $output, ImportArguments $arguments): int
    {
        ($this->told)($arguments);

        return 3;
    }
}

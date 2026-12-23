<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('empty')]
final readonly class TakesNoArguments
{
    public function __invoke(NoArguments $arguments): int
    {
        return 5;
    }
}

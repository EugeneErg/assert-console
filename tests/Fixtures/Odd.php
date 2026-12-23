<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('odd')]
final readonly class Odd
{
    public function __invoke(OddArguments $arguments): void {}
}

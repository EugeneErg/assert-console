<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;
use EugeneErg\AssertConsole\Output;

#[Command('outputs')]
final readonly class TakesTwoOutputs
{
    public function __invoke(Output $one, Output $two): void {}
}

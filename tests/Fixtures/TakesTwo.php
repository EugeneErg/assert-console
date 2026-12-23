<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('two')]
final readonly class TakesTwo
{
    public function __invoke(RebuildArguments $one, ImportArguments $two): void {}
}

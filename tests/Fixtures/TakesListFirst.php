<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('list-first')]
final readonly class TakesListFirst
{
    public function __invoke(ListFirst $arguments): void {}
}

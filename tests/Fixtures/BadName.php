<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('No name')]
final readonly class BadName
{
    public function __invoke(): void {}
}

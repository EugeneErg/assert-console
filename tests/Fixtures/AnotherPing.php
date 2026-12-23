<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('ping')]
final readonly class AnotherPing
{
    public function __invoke(): void {}
}

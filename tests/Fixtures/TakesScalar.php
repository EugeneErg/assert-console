<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('scalar')]
final readonly class TakesScalar
{
    public function __invoke(int $days): void {}
}

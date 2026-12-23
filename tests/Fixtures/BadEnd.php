<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command("ping\n")]
final readonly class BadEnd
{
    public function __invoke(): void {}
}

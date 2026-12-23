<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('ping', 'Says that it is here')]
final readonly class Ping
{
    public function __invoke(): string
    {
        return 'pong';
    }
}

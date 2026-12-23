<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;

#[Command('required')]
final readonly class Required
{
    public function __invoke(RequiredArguments $arguments): void {}
}

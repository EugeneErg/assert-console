<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;
use EugeneErg\AssertConsole\Output;

#[Command('optional')]
final readonly class TakesOptional
{
    public function __invoke(OptionalFirst $arguments, Output $output): void
    {
        $output->line("{$arguments->to} {$arguments->from} {$arguments->by}");
    }
}

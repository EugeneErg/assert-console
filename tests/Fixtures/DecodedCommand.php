<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Command;
use EugeneErg\AssertConsole\Output;

#[Command('decoded')]
final readonly class DecodedCommand
{
    public function __invoke(DecodedArguments $arguments, Output $output): void
    {
        $output->line((string) json_encode($arguments->ids));
    }
}

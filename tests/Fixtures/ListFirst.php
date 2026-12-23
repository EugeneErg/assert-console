<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Argument;

final readonly class ListFirst
{
    /** @param list<string> $files */
    public function __construct(#[Argument] public array $files, #[Argument] public string $to) {}
}

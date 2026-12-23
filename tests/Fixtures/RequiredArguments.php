<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Argument;

final readonly class RequiredArguments
{
    public function __construct(#[Argument] public string $name, public int $days, public bool $really) {}
}

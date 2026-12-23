<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Argument;

final readonly class OptionalFirst
{
    public function __construct(#[Argument] public string $to, #[Argument] public ?string $from = null, #[Argument] public string $by = '') {}
}

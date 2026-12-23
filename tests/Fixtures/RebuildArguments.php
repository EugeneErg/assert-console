<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\Assert\Attributes as A;
use EugeneErg\AssertConsole\Attributes\Option;

final readonly class RebuildArguments
{
    public function __construct(
        #[Option('how far back to look'), A\Between(1, 365)]
        public int $days = 30,
        #[Option('only tell what would be done')]
        public bool $dryRun = false,
        #[A\Length(min: 2)]
        public ?string $onlyFor = null,
        public Mode $mode = Mode::Fast,
        public int|float $share = 0.5,
        #[A\From('MAX')]
        public int $limit = 0,
    ) {}
}

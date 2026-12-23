<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use EugeneErg\AssertConsole\Attributes\Argument;

final readonly class ImportArguments
{
    /** @param list<string> $files */
    public function __construct(
        #[Argument('of the books')]
        public string $language,
        #[Argument]
        public array $files = [],
        /** @var list<string> */
        public array $tag = [],
        public string $note = '',
    ) {}
}

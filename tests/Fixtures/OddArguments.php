<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use Countable;
use EugeneErg\Assert\Attributes as A;
use EugeneErg\AssertConsole\Attributes\Argument;
use EugeneErg\AssertConsole\Attributes\Option;
use Traversable;

final readonly class OddArguments
{
    /** @param Countable&Traversable<mixed, mixed> $both */
    public function __construct(
        #[Argument('told by the place'), Option('told by the name')]
        public string $file,
        public Countable&Traversable $both,
        public mixed $any = null,
        public int|string|null $id = null,
        public Size $size = Size::Big,
        public bool $cache = true,
        #[A\From(7)]
        public int $seventh = 7,
        #[A\From('Größe'), Option('in metres')]
        public float $height = 1.5,
        public string $beast = 'a/ж',
        public string $best = '',
    ) {}
}

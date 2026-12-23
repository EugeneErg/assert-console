<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use DateTimeImmutable;
use EugeneErg\AssertHttp\Attributes\Decoded;
use EugeneErg\AssertHttp\Formats\Json;

final readonly class DecodedArguments
{
    /** @param list<int> $ids */
    public function __construct(#[Decoded(Json::class)] public array $ids, public ?DateTimeImmutable $from = null) {}
}

<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Attributes;

use Attribute;

/** Tells in the help what the option is for. A parameter is an option without it too: "--dry-run" for $dryRun. */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER)]
final readonly class Option
{
    public function __construct(public string $description = '') {}
}

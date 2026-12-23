<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Attributes;

use Attribute;

/** The parameter is given by its place and without a name: "import books.csv". An array takes all the rest. */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER)]
final readonly class Argument
{
    public function __construct(public string $description = '') {}
}

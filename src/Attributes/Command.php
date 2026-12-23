<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Attributes;

use Attribute;

/**
 * A class that does a command by its method __invoke(). It takes an object of the arguments, an Output, both or nothing;
 * an int it returns is the exit code.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Command
{
    /** @param string $name as it is called: "categories:rebuild" */
    public function __construct(public string $name, public string $description = '') {}
}

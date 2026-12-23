<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

/** Where a command writes. */
interface Output
{
    /** What the command is run for: the standard output. */
    public function line(string $text = ''): void;

    /** What is told to the person beside it: the standard output for errors. */
    public function error(string $text): void;
}

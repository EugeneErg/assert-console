<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

use Override;

/** The outputs of the process. */
final readonly class StandardOutput implements Output
{
    /**
     * @param resource $out
     * @param resource $err
     */
    public function __construct(private mixed $out = STDOUT, private mixed $err = STDERR) {}

    #[Override]
    public function line(string $text = ''): void
    {
        fwrite($this->out, $text . PHP_EOL);
    }

    #[Override]
    public function error(string $text): void
    {
        fwrite($this->err, $text . PHP_EOL);
    }
}

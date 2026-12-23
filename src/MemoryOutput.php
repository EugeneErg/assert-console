<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

use Override;

/** Keeps what is written, for the tests of commands. */
final class MemoryOutput implements Output
{
    /** @var list<string> */
    private array $lines = [];

    /** @var list<string> */
    private array $errors = [];

    #[Override]
    public function line(string $text = ''): void
    {
        $this->lines[] = $text;
    }

    #[Override]
    public function error(string $text): void
    {
        $this->errors[] = $text;
    }

    /** @return list<string> */
    public function lines(): array
    {
        return $this->lines;
    }

    /** @return list<string> */
    public function errors(): array
    {
        return $this->errors;
    }
}

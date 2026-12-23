<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests;

use EugeneErg\AssertConsole\StandardOutput;
use PHPUnit\Framework\Attributes\CoversNamespace;
use PHPUnit\Framework\TestCase;

/** @internal */
#[CoversNamespace('EugeneErg\AssertConsole')]
final class StandardOutputTest extends TestCase
{
    public function testEachGoesToItsOwnStream(): void
    {
        [$out, $err] = [fopen('php://memory', 'w+'), fopen('php://memory', 'w+')];
        self::assertIsResource($out);
        self::assertIsResource($err);

        $output = new StandardOutput($out, $err);
        $output->line('a');
        $output->line();
        $output->error('b');

        self::assertSame('a' . PHP_EOL . PHP_EOL, stream_get_contents($out, offset: 0));
        self::assertSame('b' . PHP_EOL, stream_get_contents($err, offset: 0));
    }
}

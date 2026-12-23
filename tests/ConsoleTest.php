<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests;

use EugeneErg\AssertConsole\Console;
use EugeneErg\AssertConsole\MemoryOutput;
use EugeneErg\AssertConsole\Tests\Fixtures\Mode;
use EugeneErg\AssertConsole\Tests\Fixtures\RebuildArguments;
use EugeneErg\AssertConsole\Tests\Fixtures\RebuildTree;
use EugeneErg\AssertConsole\Tests\Fixtures\ImportArguments;
use EugeneErg\AssertConsole\Tests\Fixtures\ImportBooks;
use EugeneErg\AssertConsole\Tests\Fixtures\Ping;
use EugeneErg\AssertConsole\Tests\Fixtures\Required;
use EugeneErg\AssertConsole\Tests\Fixtures\DecodedCommand;
use EugeneErg\AssertConsole\Tests\Fixtures\NoCommand;
use EugeneErg\AssertConsole\Tests\Fixtures\BadEnd;
use EugeneErg\AssertConsole\Tests\Fixtures\BadName;
use EugeneErg\AssertConsole\Tests\Fixtures\Odd;
use EugeneErg\AssertConsole\Tests\Fixtures\TakesNoArguments;
use EugeneErg\AssertConsole\Tests\Fixtures\NoInvoke;
use EugeneErg\AssertConsole\Tests\Fixtures\TakesScalar;
use EugeneErg\AssertConsole\Tests\Fixtures\TakesTwo;
use EugeneErg\AssertConsole\Tests\Fixtures\TakesTwoOutputs;
use EugeneErg\AssertConsole\Tests\Fixtures\TakesListFirst;
use EugeneErg\AssertConsole\Tests\Fixtures\TakesOptional;
use EugeneErg\AssertConsole\Tests\Fixtures\AnotherPing;
use EugeneErg\AssertConsole\Tests\Fixtures\Services;
use LogicException;
use Override;
use PHPUnit\Framework\Attributes\CoversNamespace;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

/** @internal */
#[CoversNamespace('EugeneErg\AssertConsole')]
final class ConsoleTest extends TestCase
{
    private MemoryOutput $output;

    private ?object $given = null;

    #[Override]
    protected function setUp(): void
    {
        $this->output = new MemoryOutput();
    }

    /** @param list<string> $words */
    #[DataProvider('provideOptionsAreTypedCases')]
    public function testOptionsAreTyped(array $words, RebuildArguments $expected): void
    {
        self::assertSame(0, $this->call('categories:rebuild', ...$words));
        self::assertEquals($expected, $this->given);
        self::assertSame(['Done.'], $this->output->lines());
        self::assertSame([], $this->output->errors());
    }

    /** @return iterable<string, array{list<string>, RebuildArguments}> */
    public static function provideOptionsAreTypedCases(): iterable
    {
        yield 'none' => [[], new RebuildArguments()];

        yield 'after =' => [['--days=5'], new RebuildArguments(5)];

        yield 'after a space' => [['--days', '5', '--dry-run'], new RebuildArguments(5, true)];

        yield 'a flag with a value' => [['--dry-run=false', '--mode=full'], new RebuildArguments(mode: Mode::Full)];

        yield 'a flag takes no word' => [['--dry-run', '--only-for=a=b'], new RebuildArguments(dryRun: true, onlyFor: 'a=b')];


        yield 'a number below zero' => [['--share', '-1.5', '--MAX=-2'], new RebuildArguments(share: -1.5, limit: -2)];
    }

    /** @param list<string> $words */
    #[DataProvider('provideArgumentsGoByTheirPlacesCases')]
    public function testArgumentsGoByTheirPlaces(array $words, ImportArguments $expected): void
    {
        self::assertSame(3, $this->call('books:import', ...$words));
        self::assertEquals($expected, $this->given);
    }

    /** @return iterable<string, array{list<string>, ImportArguments}> */
    public static function provideArgumentsGoByTheirPlacesCases(): iterable
    {
        yield 'the first' => [['fr'], new ImportArguments('fr')];

        yield 'the rest go to the list' => [['fr', 'a.csv', 'b.csv', 'c.csv'], new ImportArguments('fr', ['a.csv', 'b.csv', 'c.csv'])];

        yield 'options between' => [['--tag=new', 'fr', '--tag', 'old', 'a.csv', '--tag=x'], new ImportArguments('fr', ['a.csv'], ['new', 'old', 'x'])];

        yield 'all after -- are values' => [['fr', '--', '--tag=x', '--', '-h'], new ImportArguments('fr', ['--tag=x', '--', '-h'])];

        yield 'a dash inside' => [['fr', 'a-b.csv'], new ImportArguments('fr', ['a-b.csv'])];

        yield 'a dash alone is a value' => [['fr', '-', '-.5', '-7'], new ImportArguments('fr', ['-', '-.5', '-7'])];

        yield 'a value with a dash' => [['fr', '--note', '-x'], new ImportArguments('fr', note: '-x')];
    }

    /**
     * @param list<string> $words
     * @param list<string> $errors
     */
    #[DataProvider('provideAWrongCallIsNotRunCases')]
    public function testAWrongCallIsNotRun(array $words, array $errors): void
    {
        self::assertSame(2, $this->call(...$words));
        self::assertSame($errors, $this->output->errors());
        self::assertNull($this->given);
        self::assertSame([], $this->output->lines());
    }

    /** @return iterable<string, array{list<string>, list<string>}> */
    public static function provideAWrongCallIsNotRunCases(): iterable
    {
        yield 'all the rules at once' => [
            ['categories:rebuild', '--days=500', '--only-for=x', '--MAX=many'],
            ['--days must be greater than or equal to 1 and less than or equal to 365', 'length of --only-for must be greater than or equal to 2', '--MAX must be of type int, string given'],
        ];

        yield 'what is required' => [['required'], ['name must exist', '--days must exist', '--really must exist']];

        yield 'all the words at once' => [
            ['categories:rebuild', '--dais=5', '-v', 'more', '--days=1', '--days=2', '--only-for', '--mode'],
            [
                '--dais: there is no such option. Did you mean --days?',
                '-v: there is no such option.',
                'more: the command takes nothing more.',
                '--days is given twice.',
                '--only-for needs a value: --only-for=...',
                '--mode needs a value: --mode=...',
            ],
        ];

        yield 'two slips' => [['required', '--daxx=1'], ['--daxx: there is no such option. Did you mean --days?']];

        yield 'three slips' => [['required', '--dxxx=1'], ['--dxxx: there is no such option.']];

        yield 'an argument is no option' => [['required', 'x', 'y', '--name=z'], ['y: the command takes nothing more.', '--name: there is no such option.']];

        yield 'a command that is not' => [['categories:rebild'], ['categories:rebild: there is no such command. Did you mean categories:rebuild?']];

        yield 'nothing like it' => [['dance'], ['dance: there is no such command.']];

        yield 'the nearest' => [['pin'], ['pin: there is no such command. Did you mean ping?']];

        yield 'not its format' => [['decoded', '--ids=[1'], ['--ids: Not JSON: Syntax error']];
    }

    public function testACommandMayTakeNothing(): void
    {
        self::assertSame(0, $this->call('ping'));
        self::assertSame(0, $this->call('decoded', '--ids=[1,2]'));
        self::assertSame(['[1,2]'], $this->output->lines());
    }

    #[DataProvider('provideCommandsAreListedCases')]
    public function testCommandsAreListed(string ...$words): void
    {
        self::assertSame(0, $this->call(...$words));
        self::assertSame([
            '  books:import',
            '  categories:rebuild  Builds the tree of categories again',
            '  decoded',
            '  ping                Says that it is here',
            '  required',
        ], $this->output->lines());
    }

    /** @return iterable<string, list<string>> */
    public static function provideCommandsAreListedCases(): iterable
    {
        yield 'no words' => [];

        yield '--help' => ['--help'];

        yield '-h' => ['-h'];
    }

    public function testACommandTellsWhatItTakes(): void
    {
        self::assertSame(0, $this->call('categories:rebuild', '--days=0', '--help'));
        self::assertSame([
            'categories:rebuild [--days=...] [--dry-run] [--only-for=...] [--mode=...] [--share=...] [--MAX=...]',
            '',
            'Builds the tree of categories again',
            '',
            '  --days      int, 30 by default          how far back to look',
            '  --dry-run                               only tell what would be done',
            '  --only-for  string',
            '  --mode      fast|full, fast by default',
            '  --share     int|float, 0.5 by default',
            '  --MAX       int, 0 by default',
        ], $this->output->lines());
        self::assertNull($this->given);
    }

    public function testTheHelpOfArguments(): void
    {
        self::assertSame(0, $this->call('books:import', '-h'));
        self::assertSame([
            'books:import <language> [<files>...] [--tag=...] [--note=...]',
            '',
            '  language  string, required  of the books',
            '  files     any number',
            '  --tag     any number',
            '  --note    string',
        ], $this->output->lines());
    }

    public function testTheHelpOfFlagsAndOfNothing(): void
    {
        $this->call('ping', '-h');
        $this->call('required', '-h');
        $this->call('decoded', '-h');
        self::assertSame([
            'ping',
            '',
            'Says that it is here',
            'required <name> --days=... --really',
            '',
            '  name      string, required',
            '  --days    int, required',
            '  --really  required',
            'decoded --ids=... [--from=...]',
            '',
            '  --ids   json, required',
            '  --from  date',
        ], $this->output->lines());
    }

    public function testWrongClassesAreToldTogether(): void
    {
        $output = 'EugeneErg\AssertConsole\Output';
        $here = __NAMESPACE__ . '\Fixtures';
        $takes = "it may take one object of the arguments and one {$output}, and services go to the constructor.";
        $problems = [
            'Nowhere: there is no such class.',
            "{$here}\\NoCommand is given as a command, but has no #[Command('name')].",
            "{$here}\\BadName: the name of a command is of small letters, digits, \":\", \".\", \"_\" and \"-\", not \"No name\".",
            "{$here}\\BadEnd: the name of a command is of small letters, digits, \":\", \".\", \"_\" and \"-\", not \"ping\n\".",
            "{$here}\\NoInvoke is a command, but has no method __invoke().",
            "{$here}\\TakesScalar::__invoke() takes \$days: {$takes}",
            "{$here}\\TakesTwo::__invoke() takes \$two: {$takes}",
            "{$here}\\TakesTwoOutputs::__invoke() takes \$two: {$takes}",
            "{$here}\\ListFirst: the argument to never gets a value: files before it takes all the rest, so an array goes last.",
            "Both {$here}\\Ping and {$here}\\AnotherPing are the command ping.",
        ];

        /** @var array<class-string> $commands */
        $commands = ['Nowhere', NoCommand::class, BadName::class, BadEnd::class, NoInvoke::class, TakesScalar::class, TakesTwo::class, TakesTwoOutputs::class, TakesListFirst::class, Ping::class, AnotherPing::class];
        $console = new Console(new Services([]), $commands, $this->output);

        self::assertSame($problems, $console->problems());
        $this->expectExceptionObject(new LogicException(implode(PHP_EOL, $problems)));
        $console->run(['console']);
    }

    public function testEveryTypeIsTold(): void
    {
        $console = new Console(new Services([]), [Odd::class], $this->output);

        self::assertSame(0, $console->run(['console', 'odd', '-h']));
        self::assertSame([
            'odd <file> --both=... [--any=...] [--id=...] [--size=...] [--cache] [--7=...] [--Größe=...] [--beast=...] [--best=...]',
            '',
            '  file     string, required        told by the place',
            '  --both   required',
            '  --any',
            '  --id     string|int',
            '  --size   1|2, 2 by default',
            '  --cache  true by default',
            '  --7      int, 7 by default',
            '  --Größe  float, 1.5 by default   in metres',
            '  --beast  string, a/ж by default',
            '  --best   string',
        ], $this->output->lines());
        self::assertSame(2, $console->run(['console', 'odd', '--bes=x']));
        self::assertSame(['--bes: there is no such option. Did you mean --best?'], $this->output->errors());
    }

    public function testThereAreNoCommands(): void
    {
        self::assertSame(0, (new Console(new Services([]), [], $this->output))->run(['console']));
        self::assertSame(['There are no commands.'], $this->output->lines());
    }

    public function testAClassOfNoArguments(): void
    {
        $console = new Console(new Services([TakesNoArguments::class => new TakesNoArguments()]), [TakesNoArguments::class], $this->output);

        self::assertSame(5, $console->run(['console', 'empty']));
    }

    public function testArgumentsMayBeLeftOut(): void
    {
        $console = new Console(new Services([TakesOptional::class => new TakesOptional()]), [TakesOptional::class], $this->output);

        self::assertSame([], $console->problems());
        self::assertSame(0, $console->run(['console', 'optional', 'a']));
        self::assertSame(0, $console->run(['console', 'optional', 'a', 'b', 'c']));
        self::assertSame(['a  ', 'a b c'], $this->output->lines());
    }

    public function testTheContainerGivesSomethingElse(): void
    {
        $this->expectExceptionObject(new LogicException('The container has given no ' . Ping::class . '.'));
        (new Console(new Services([Ping::class => new stdClass()]), [Ping::class], $this->output))->run(['console', 'ping']);
    }

    private function call(string ...$words): int
    {
        $told = function (object $arguments): void {
            $this->given = $arguments;
        };
        $services = [RebuildTree::class => new RebuildTree($told), ImportBooks::class => new ImportBooks($told), Ping::class => new Ping(), Required::class => new Required(), DecodedCommand::class => new DecodedCommand()];

        return (new Console(new Services($services), array_keys($services), $this->output))->run(['console', ...array_values($words)]);
    }
}

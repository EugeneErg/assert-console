# eugene-erg/assert-console

Console commands by [eugene-erg/assert](https://github.com/EugeneErg/Assert). The arguments of a command are a class: its types and attributes say what may be given, everything that is wrong is told at once, and the help is made of the same class.

```bash
composer require eugene-erg/assert-console
```

PHP 8.3+, no framework: it needs only a PSR-11 container.

## A command

```php
use EugeneErg\Assert\Attributes as A;
use EugeneErg\AssertConsole\Attributes\{Argument, Command, Option};
use EugeneErg\AssertConsole\Output;

final readonly class RebuildArguments
{
    /** @param list<string> $languages */
    public function __construct(
        #[Argument('which to rebuild, all without them')] public array $languages = [],
        #[Option('how far back to look'), A\Between(1, 365)] public int $days = 30,
        #[Option('only tell what would be done')] public bool $dryRun = false,
    ) {}
}

#[Command('categories:rebuild', 'Builds the tree of categories again')]
final readonly class RebuildTree
{
    public function __construct(private Categories $categories) {}

    public function __invoke(RebuildArguments $arguments, Output $output): void
    {
        $output->line("{$this->categories->rebuild($arguments->days)} categories");
    }
}
```

`__invoke()` takes the object of the arguments, an `Output`, both in any order, or nothing. Services go to the constructor, and the container makes the command only when it is called. An `int` it returns is the exit code; anything else is `0`.

```php
#!/usr/bin/env php
<?php

require __DIR__ . '/vendor/autoload.php';

exit((new Console($container, [RebuildTree::class, ImportBooks::class]))->run($argv));
```

## What is given

| In the class | In the command line |
|---|---|
| `int $days` | `--days=5`, `--days 5` |
| `bool $dryRun` | `--dry-run`, `--dry-run=false` |
| `array $tag` | `--tag=new --tag=old` |
| `#[Argument] string $file` | `books.csv`, by its place |
| `#[Argument] array $files` | all the rest; goes last |
| `Mode $mode`, a backed enum | `--mode=full` |
| `DateTimeImmutable $from` | `--from=2026-01-31` |
| `#[Decoded(Json::class)] array $ids` | `--ids=[1,2]` |

- The text becomes the type of its parameter by the rules of [assert-http](https://github.com/EugeneErg/assert-http) for a request. The elements of an array stay strings unless `#[A\Each(new A\Type('int'))]` tells their type.
- `#[A\From('max')]` and `#[A\Keys]` of Assert give an option another name.
- After `--` all is arguments, with a dash or not. A value that begins with `--` is given after `=`.
- There are no short options: `-d` would have to be guessed.
- A secret does not belong in a command line: the list of processes shows it. Take it from the environment.

## What is wrong

```
$ php console categories:rebuild --days=500 --dry-run=maybe
--days must be greater than or equal to 1 and less than or equal to 365
--dry-run must be of type bool, string given

$ php console categories:rebuild --dais=5
--dais: there is no such option. Did you mean --days?
```

A command that is called wrong is not run and not even made; the exit code is `2`. An exception of a command is not caught: what to do with it is for the application to say.

Words that no parameter takes are told first, and the values are checked once there are none.

## Help

`php console` lists the commands, `php console categories:rebuild --help` tells of one:

```
categories:rebuild [<languages>...] [--days=...] [--dry-run]

Builds the tree of categories again

  languages  any number          which to rebuild, all without them
  --days     int, 30 by default  how far back to look
  --dry-run                      only tell what would be done
```

## Tests

`problems()` tells what is wrong with the classes themselves: no `#[Command]`, two commands of one name, an argument that never gets a value. `run()` throws the same as a `LogicException`, so a mistake is not left for the day the command is needed.

```php
self::assertSame([], $console->problems());
```

`MemoryOutput` keeps what a command writes:

```php
$output = new MemoryOutput();
$command(new RebuildArguments(days: 5), $output);

self::assertSame(['12 categories'], $output->lines());
```

## License

MIT

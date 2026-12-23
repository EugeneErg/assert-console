<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

use EugeneErg\Assert\Assert;
use EugeneErg\Assert\ValidationException;
use EugeneErg\AssertHttp\Input;
use EugeneErg\AssertHttp\UnreadableInput;
use LogicException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;

/**
 * Runs the commands of an application:
 *
 *     exit((new Console($container, [RebuildTree::class]))->run($argv));
 */
final readonly class Console
{
    /** The command is called wrong, and was not run. */
    public const int WRONG_CALL = 2;

    /** @param array<class-string> $commands services of the container; one is made only when it is run */
    public function __construct(private ContainerInterface $services, private array $commands, private Output $output = new StandardOutput()) {}

    /**
     * @param list<string> $words as $argv has them: the script, the name of the command, what is for it
     *
     * @return int the exit code
     *
     * @throws ContainerExceptionInterface when the command cannot be made
     * @throws LogicException              a class is no command: what problems() tells
     */
    public function run(array $words): int
    {
        [$signatures, $problems] = $this->read();

        if ($problems !== []) {
            throw new LogicException(implode(PHP_EOL, $problems));
        }

        $name = $words[1] ?? '--help';

        if ($name === '--help' || $name === '-h') {
            (new Help($this->output))->all($signatures);

            return 0;
        }

        $signature = $signatures[$name] ?? null;

        if ($signature === null) {
            $this->output->error("{$name}: there is no such command." . Likely::of($name, array_keys($signatures)));

            return self::WRONG_CALL;
        }

        $line = new Line(\array_slice($words, 2), $signature->fields);

        if ($line->asksHelp) {
            (new Help($this->output))->one($signature);

            return 0;
        }

        return $line->errors === [] ? $this->call($signature, $line->texts) : $this->refuse($line->errors);
    }

    /**
     * What is wrong with the classes of the commands: ask it in a test.
     *
     * @return list<string>
     */
    public function problems(): array
    {
        return $this->read()[1];
    }

    /** @return array{array<string, Signature>, list<string>} the commands by name, and what is wrong with them */
    private function read(): array
    {
        $signatures = $problems = [];

        foreach ($this->commands as $class) {
            try {
                $signature = Signature::of($class);
            } catch (LogicException $exception) {
                $problems[] = $exception->getMessage();

                continue;
            }

            $same = $signatures[$signature->name] ?? $signature;
            $signatures[$signature->name] = $signature;

            if ($same !== $signature) {
                $problems[] = "Both {$same->class} and {$class} are the command {$signature->name}.";
            }
        }

        return [$signatures, $problems];
    }

    /**
     * @param array<array-key, list<string>|string> $texts
     *
     * @throws ContainerExceptionInterface
     */
    private function call(Signature $signature, array $texts): int
    {
        $arguments = null;

        if ($signature->arguments !== null) {
            $data = $errors = [];

            foreach ($signature->fields as $field) {
                if (!isset($texts[$field->key])) {
                    continue;
                }

                try { // one at a time: the exception does not tell of which it is
                    $data += (new Input(body: [$field->key => $texts[$field->key]], textual: true))->data($signature->arguments);
                } catch (UnreadableInput $exception) {
                    $errors[] = "{$field->label()}: {$exception->getMessage()}";
                }
            }

            if ($errors !== []) {
                return $this->refuse($errors);
            }

            try {
                $arguments = Assert::hydrate($signature->arguments, $data);
            } catch (ValidationException $exception) {
                return $this->refuse(array_map((new Labels($signature->fields))->message(...), $exception->violations));
            }
        }

        $command = $this->services->get($signature->class);

        if (!\is_callable($command)) {
            throw new LogicException("The container has given no {$signature->class}.");
        }

        $code = $command(...array_map(fn(string $what): ?object => $what === 'output' ? $this->output : $arguments, $signature->takes));

        return \is_int($code) ? $code : 0;
    }

    /** @param list<string> $errors */
    private function refuse(array $errors): int
    {
        array_map($this->output->error(...), $errors);

        return self::WRONG_CALL;
    }
}

<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

use EugeneErg\Assert\Assert;
use EugeneErg\AssertConsole\Attributes\Command;
use LogicException;
use ReflectionClass;
use ReflectionNamedType;

/**
 * What a class says about its command.
 *
 * @internal
 */
final readonly class Signature
{
    /**
     * @param class-string               $class
     * @param null|class-string          $arguments the class of the arguments
     * @param list<'arguments'|'output'> $takes     what __invoke() is given, in its order
     * @param list<Field>                $fields
     */
    private function __construct(
        public string $class,
        public string $name,
        public string $description,
        public ?string $arguments,
        public array $takes,
        public array $fields,
    ) {}

    /**
     * @param class-string $class
     *
     * @throws LogicException what is wrong with the class, and how to mend it
     */
    public static function of(string $class): self
    {
        if (!class_exists($class)) {
            throw new LogicException("{$class}: there is no such class.");
        }

        $reflection = new ReflectionClass($class);
        $command = ($reflection->getAttributes(Command::class)[0] ?? null)?->newInstance()
            ?? throw new LogicException("{$class} is given as a command, but has no #[Command('name')].");

        if (preg_match('/^[a-z0-9][a-z0-9:._-]*$/D', $command->name) !== 1) {
            throw new LogicException("{$class}: the name of a command is of small letters, digits, \":\", \".\", \"_\" and \"-\", not \"{$command->name}\".");
        }

        if (!$reflection->hasMethod('__invoke')) {
            throw new LogicException("{$class} is a command, but has no method __invoke().");
        }

        $arguments = null;
        $takes = [];

        foreach ($reflection->getMethod('__invoke')->getParameters() as $parameter) {
            $type = $parameter->getType();
            $name = $type instanceof ReflectionNamedType ? $type->getName() : '';
            $isOutput = $name === Output::class;

            if ((!$isOutput && !class_exists($name)) || \in_array($isOutput ? 'output' : 'arguments', $takes, true)) {
                throw new LogicException("{$class}::__invoke() takes \${$parameter->getName()}: it may take one object of the arguments and one " . Output::class . ', and services go to the constructor.');
            }

            $takes[] = $isOutput ? 'output' : 'arguments';

            if (class_exists($name)) {
                $arguments = $name;
            }
        }

        // @var null|class-string $arguments
        return new self($class, $command->name, $command->description, $arguments, $takes, $arguments === null ? [] : self::fields($arguments));
    }

    /**
     * @param class-string $class
     *
     * @return list<Field>
     *
     * @throws LogicException
     */
    private static function fields(string $class): array
    {
        $reflections = (new ReflectionClass($class))->getConstructor()?->getParameters() ?? [];
        $fields = [];

        foreach (Assert::parameters($class) as $place => $parameter) {
            if (isset($reflections[$place])) {
                $fields[] = Field::of($parameter, $reflections[$place]);
            }
        }

        $list = null;

        foreach ($fields as $field) {
            if ($field->isArgument && $list !== null) {
                throw new LogicException("{$class}: the argument {$field->name} never gets a value: {$list} before it takes all the rest, so an array goes last.");
            }

            $list = $field->isArgument && $field->isList ? $field->name : $list;
        }

        return $fields;
    }
}

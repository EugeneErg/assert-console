<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

use BackedEnum;
use DateTimeInterface;
use EugeneErg\Assert\Attributes\KeyCase;
use EugeneErg\Assert\Parameter;
use EugeneErg\AssertConsole\Attributes\Argument;
use EugeneErg\AssertConsole\Attributes\Option;
use EugeneErg\AssertHttp\Attributes\Decoded;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionType;
use ReflectionUnionType;

/**
 * One parameter of the class of arguments, as the command line gives it.
 *
 * @internal
 */
final readonly class Field
{
    private function __construct(
        /** @var int|string of the data of Assert */
        public int|string $key,
        /** without the dashes: "dry-run" */
        public string $name,
        /** given by its place */
        public bool $isArgument,
        /** is said alone, with no value */
        public bool $isFlag,
        /** may be given many times */
        public bool $isList,
        public bool $isRequired,
        public string $description,
        /** what it takes, for the help */
        public string $type,
        /** for the help too; empty when there is none to show */
        public string $default,
    ) {}

    public static function of(Parameter $parameter, ReflectionParameter $reflection): self
    {
        $names = self::names($reflection->getType());
        $argument = ($reflection->getAttributes(Argument::class)[0] ?? null)?->newInstance();
        $option = ($reflection->getAttributes(Option::class)[0] ?? null)?->newInstance();

        $decoded = ($reflection->getAttributes(Decoded::class)[0] ?? null)?->newInstance();

        return new self(
            $parameter->key,
            $parameter->key === $parameter->name ? KeyCase::Kebab->of($parameter->name) : (string) $parameter->key,
            $argument !== null,
            $argument === null && $names === ['bool'],
            $names === ['array'] && $decoded === null, // a text of a format is one
            $parameter->required,
            $argument->description ?? $option->description ?? '',
            $decoded === null ? implode('|', array_map(self::type(...), $names)) : strtolower((new ReflectionClass($decoded->decoder))->getShortName()),
            $reflection->isDefaultValueAvailable() ? self::shown($reflection->getDefaultValue()) : '',
        );
    }

    /** As a person writes it. */
    public function label(): string
    {
        return $this->isArgument ? $this->name : "--{$this->name}";
    }

    /** @return array<int, string> of the types, null apart */
    private static function names(?ReflectionType $type): array
    {
        $names = match (true) {
            $type instanceof ReflectionNamedType => [$type->getName()],
            $type instanceof ReflectionUnionType => array_merge(...array_map(self::names(...), $type->getTypes())),
            default => [],
        };

        return array_diff($names, ['null', 'mixed']);
    }

    private static function type(string $name): string
    {
        return match (true) {
            is_a($name, BackedEnum::class, true) => implode('|', array_column($name::cases(), 'value')),
            is_a($name, DateTimeInterface::class, true) => 'date',
            $name === 'array' => 'any number',
            default => $name,
        };
    }

    private static function shown(mixed $default): string
    {
        return match (true) {
            $default === true => 'true',
            $default instanceof BackedEnum => (string) $default->value,
            \is_scalar($default) => (string) $default,
            default => '',
        };
    }
}

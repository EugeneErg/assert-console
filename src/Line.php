<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

/**
 * The words after the name of a command, told apart by the fields it takes.
 *
 * @internal
 */
final readonly class Line
{
    /** @var array<array-key, list<string>|string> the texts by the keys of the data */
    public array $texts;

    /** @var list<string> what no field takes */
    public array $errors;

    /** "--help" or "-h", unless the command takes an option of that name */
    public bool $asksHelp;

    /**
     * @param list<string> $words
     * @param list<Field>  $fields
     */
    public function __construct(array $words, array $fields)
    {
        $options = $arguments = $texts = $lists = $errors = [];

        foreach ($fields as $field) {
            if ($field->isArgument) {
                $arguments[] = $field;
            } else {
                $options[$field->name] = $field;
            }
        }

        $isOver = false; // "--" says that all after it are arguments

        while ($words !== []) {
            $word = array_shift($words);

            if ($word === '--' && !$isOver) {
                $isOver = true;

                continue;
            }

            if ($isOver || preg_match('/^-(?![\d.]|$)/', $word) !== 1) { // "-5" and "-" are values
                $field = $arguments[0] ?? null;

                if ($field === null) {
                    $errors[] = "{$word}: the command takes nothing more.";
                } elseif ($field->isList) {
                    $lists[$field->key][] = $word;
                } else {
                    $texts[$field->key] = $word;
                    array_shift($arguments);
                }

                continue;
            }

            $name = substr($word, 0, strcspn($word, '='));
            $value = $name === $word ? null : substr($word, \strlen($name) + 1);
            $field = str_starts_with($name, '--') ? $options[substr($name, 2)] ?? null : null;

            if ($field === null && \in_array($word, ['--help', '-h'], true)) {
                $this->texts = $this->errors = [];
                $this->asksHelp = true;

                return;
            }

            if ($field === null) {
                $errors[] = "{$name}: there is no such option." . Likely::of($name, array_map(static fn(Field $field): string => $field->label(), $options));

                continue;
            }

            if ($value === null && $field->isFlag) {
                $value = 'true';
            } elseif ($value === null && isset($words[0]) && !str_starts_with($words[0], '--')) {
                $value = array_shift($words);
            }

            if ($value === null) {
                $errors[] = "{$name} needs a value: {$name}=...";
            } elseif ($field->isList) {
                $lists[$field->key][] = $value;
            } elseif (isset($texts[$field->key])) {
                $errors[] = "{$name} is given twice.";
            } else {
                $texts[$field->key] = $value;
            }
        }

        $this->texts = $texts + $lists;
        $this->errors = $errors;
        $this->asksHelp = false;
    }
}

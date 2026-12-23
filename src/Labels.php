<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

use EugeneErg\Assert\Message;
use EugeneErg\Assert\Violation;

/**
 * Messages with the names as they are written in the command line: "--dry-run must ..." and not "dryRun must ...".
 *
 * @internal
 */
final readonly class Labels
{
    /** @var array<array-key, string> by the keys of the data */
    private array $labels;

    /** @param list<Field> $fields */
    public function __construct(array $fields)
    {
        $labels = [];

        foreach ($fields as $field) {
            $labels[$field->key] = $field->label();
        }

        $this->labels = $labels;
    }

    public function message(Violation $violation): string
    {
        if ($violation->code === Violation::ANY) {
            return implode(' or ', array_map(fn(array $all): string => implode(' and ', array_map($this->message(...), $all)), $violation->alternatives));
        }

        $arguments = $violation->arguments;

        foreach (['subject' => $violation->path] + $violation->paths as $argument => $path) {
            $key = $path[0] ?? '';

            if (isset($this->labels[$key], $arguments[$argument])) {
                // the path is alone, or goes after "length of"
                $arguments[$argument] = substr(str_replace(" of {$key}", " of {$this->labels[$key]}", " of {$arguments[$argument]}"), 4);
            }
        }

        return $arguments === $violation->arguments ? $violation->message : Message::render($violation->template, $arguments);
    }
}

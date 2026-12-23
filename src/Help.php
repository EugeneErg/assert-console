<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole;

/**
 * What the console tells about the commands.
 *
 * @internal
 */
final readonly class Help
{
    public function __construct(private Output $output) {}

    /** @param array<string, Signature> $signatures */
    public function all(array $signatures): void
    {
        if ($signatures === []) {
            $this->output->line('There are no commands.');
        } else {
            ksort($signatures);
            $this->table(array_map(static fn(Signature $signature): array => [$signature->name, $signature->description], $signatures));
        }
    }

    public function one(Signature $signature): void
    {
        $words = [$signature->name];
        $rows = [];

        foreach ($signature->fields as $field) {
            $word = $field->isArgument ? "<{$field->name}>" . ($field->isList ? '...' : '') : $field->label() . ($field->isFlag ? '' : '=...');
            $words[] = $field->isRequired ? $word : "[{$word}]";
            $about = array_filter([$field->isFlag ? '' : $field->type, $field->isRequired ? 'required' : '', $field->default === '' ? '' : "{$field->default} by default"], static fn(string $part): bool => $part !== '');
            $rows[] = [$field->label(), implode(', ', $about), $field->description];
        }

        $this->output->line(implode(' ', $words));

        if ($signature->description !== '') {
            $this->output->line();
            $this->output->line($signature->description);
        }

        if ($rows !== []) {
            $this->output->line();
            $this->table($rows);
        }
    }

    /** @param non-empty-array<array-key, list<string>> $rows */
    private function table(array $rows): void
    {
        foreach ($rows as $row) {
            $line = '';

            foreach ($row as $column => $text) {
                $line .= '  ' . mb_str_pad($text, max(array_map(static fn(array $other): int => mb_strlen($other[$column] ?? ''), $rows)));
            }

            $this->output->line(rtrim($line));
        }
    }
}

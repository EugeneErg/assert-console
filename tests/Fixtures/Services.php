<?php

declare(strict_types=1);

namespace EugeneErg\AssertConsole\Tests\Fixtures;

use Override;
use Psr\Container\ContainerInterface;
use RuntimeException;

final readonly class Services implements ContainerInterface
{
    /** @param array<string, mixed> $services */
    public function __construct(private array $services) {}

    #[Override]
    public function get(string $id): mixed
    {
        return $this->services[$id] ?? throw new RuntimeException("{$id} is not made for this call.");
    }

    #[Override]
    public function has(string $id): bool
    {
        return isset($this->services[$id]);
    }
}

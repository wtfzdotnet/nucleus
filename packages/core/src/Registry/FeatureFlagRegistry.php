<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Registry;

use Wtfzdotnet\Nucleus\Definition\FeatureFlagDefinition;
use Wtfzdotnet\Nucleus\Exception\Registry\DuplicateDefinition;

class FeatureFlagRegistry
{
    /** @var array<string, FeatureFlagDefinition> */
    private array $definitions = [];

    public function add(FeatureFlagDefinition $definition): void
    {
        $identifier = $definition->getIdentifier();

        if (isset($this->definitions[$identifier])) {
            throw DuplicateDefinition::forIdentifier($identifier);
        }

        $this->definitions[$identifier] = $definition;
    }

    public function get(string $identifier): ?FeatureFlagDefinition
    {
        return $this->definitions[$identifier] ?? null;
    }

    public function has(string $identifier): bool
    {
        return isset($this->definitions[$identifier]);
    }

    /** @return array<string, FeatureFlagDefinition> */
    public function all(): array
    {
        return $this->definitions;
    }
}

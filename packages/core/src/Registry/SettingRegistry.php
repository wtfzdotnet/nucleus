<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Registry;

use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Exception\Registry\DuplicateDefinition;

class SettingRegistry
{
    /** @var array<string, SettingDefinition> */
    private array $definitions = [];

    public function add(SettingDefinition $definition): void
    {
        $identifier = $definition->getIdentifier();

        if (isset($this->definitions[$identifier])) {
            throw DuplicateDefinition::forIdentifier($identifier);
        }

        $this->definitions[$identifier] = $definition;
    }

    public function get(string $identifier): ?SettingDefinition
    {
        return $this->definitions[$identifier] ?? null;
    }

    public function has(string $identifier): bool
    {
        return isset($this->definitions[$identifier]);
    }

    /** @return array<string, SettingDefinition> */
    public function all(): array
    {
        return $this->definitions;
    }
}

<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Builder;

use RuntimeException;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;

class SettingRegistryBuilder
{
    /** @var SettingDefinition[] */
    private array $definitions = [];
    private bool $isCompiled = false;

    public function addSetting(SettingDefinition $definition): self
    {
        if ($this->isCompiled) {
            throw new RuntimeException(
                'Adding a setting to the registry whilst it is already compiled is not possible.',
            );
        }

        $this->definitions[] = $definition;

        return $this;
    }

    public function compile(): SettingRegistry
    {
        if ($this->isCompiled) {
            throw new RuntimeException('Already compiled.');
        }

        $this->isCompiled = true;

        $registry = new SettingRegistry();
        foreach ($this->definitions as $definition) {
            $registry->add($definition);
        }

        return $registry;
    }
}

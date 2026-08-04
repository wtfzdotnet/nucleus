<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Builder;

use RuntimeException;
use Wtfzdotnet\Nucleus\Definition\FeatureFlagDefinition;
use Wtfzdotnet\Nucleus\Registry\FeatureFlagRegistry;

class FeatureFlagRegistryBuilder
{
    /** @var FeatureFlagDefinition[] */
    private array $definitions = [];
    private bool $isCompiled = false;

    public function addFeatureFlag(FeatureFlagDefinition $definition): self
    {
        if ($this->isCompiled) {
            throw new RuntimeException(
                'Adding a feature flag to the registry whilst it is already compiled is not possible.',
            );
        }

        $this->definitions[] = $definition;

        return $this;
    }

    public function compile(): FeatureFlagRegistry
    {
        if ($this->isCompiled) {
            throw new RuntimeException('Already compiled.');
        }

        $this->isCompiled = true;

        $registry = new FeatureFlagRegistry();
        foreach ($this->definitions as $definition) {
            $registry->add($definition);
        }

        return $registry;
    }
}

<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Builder;

use RuntimeException;
use Wtfzdotnet\Nucleus\Collection\Factories;
use Wtfzdotnet\Nucleus\Collection\Settings;
use Wtfzdotnet\Nucleus\Registry\FeatureFlagRegistry;

class FeatureFlagRegistryBuilder
{
    protected FeatureFlagRegistry $registry;
    protected Factories $factories;
    protected Settings $settings;
    protected bool $isCompiled;

    /**
     * Add settings to the registry before compiling it.
     *
     * @param array $data
     */
    public function addFeatureFlag(array $data = []): void
    {
        if ($this->isCompiled) {
            throw new RuntimeException('Adding setting to the registry whilst it is already compiled is not possible.');
        }
    }

    public function compile(): void
    {
        if ($this->isCompiled) {
            throw new RuntimeException('Already compiled.');
        }
    }
}

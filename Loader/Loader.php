<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Loader;

interface Loader
{
    public function retrieveSettings(): array;

    public function retrieveFeatureFlags(): array;
}

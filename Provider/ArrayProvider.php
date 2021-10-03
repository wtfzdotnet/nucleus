<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Collection\Settings;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

class ArrayProvider implements Provider
{
    protected Settings $configuration;

    public function __construct(Settings $configuration)
    {
        $this->configuration = $configuration;
    }

    public function find(Criteria $criteria): Settings
    {
        return $this->configuration->matching($criteria);
    }
}

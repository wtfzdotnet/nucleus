<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Resolver;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

interface Resolver
{
    public function resolve(string $setting, ?Contexts $contexts = null, ?Criteria $criteria = null): Resolution;
}

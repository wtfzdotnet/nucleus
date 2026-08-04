<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

interface Provider
{
    public function find(Criteria $criteria): Records;
}

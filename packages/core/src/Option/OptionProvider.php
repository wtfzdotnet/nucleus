<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Option;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\Options;

interface OptionProvider
{
    public function getOptions(?Contexts $contexts = null): Options;
}

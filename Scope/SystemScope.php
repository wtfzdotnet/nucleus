<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Scope;

use Wtfzdotnet\Nucleus\Collection\Options;

class SystemScope extends NamedScope
{
    public function __construct(?Scope $parentScope = null, ?Options $options = null)
    {
        parent::__construct('system', 'System', $parentScope, $options);
    }
}

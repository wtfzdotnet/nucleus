<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Context;

use Wtfzdotnet\Nucleus\Scope\Scope;

class ScopeContext implements Context
{
    protected Scope $scope;

    public function __construct(Scope $scope)
    {
        $this->scope = $scope;
    }

    public function getScope(): Scope
    {
        return $this->scope;
    }
}

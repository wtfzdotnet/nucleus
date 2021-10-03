<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Context;

use Wtfzdotnet\Nucleus\Collection\OrderedScopes;

class OrderedScopesContext implements Context
{
    protected OrderedScopes $orderedScopes;

    public function __construct(OrderedScopes $orderedScopes)
    {
        $this->orderedScopes = $orderedScopes;
    }

    public function getOrderedScopes(): OrderedScopes
    {
        return $this->orderedScopes;
    }
}

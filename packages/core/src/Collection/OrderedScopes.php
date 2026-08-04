<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Collection;

// @todo set parent recursively
use function array_map;

use Wtfzdotnet\Nucleus\Scope\Scope;

class OrderedScopes extends Scopes
{
    public static function fromLeafScope(Scope $leafScope): self
    {
        return new self($leafScope->getAncestryChain());
    }

    /** @return string[] */
    public function getOrder(): array
    {
        return array_map(static function (Scope $scope) {
            return $scope->getIdentifier();
        }, $this->toArray());
    }
}

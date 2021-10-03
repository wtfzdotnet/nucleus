<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Collection;

// @todo set parent recursively
use Wtfzdotnet\Nucleus\Scope\Scope;

use function array_map;

class OrderedScopes extends Scopes
{
    public function getOrder(): array
    {
        return array_map(static function (Scope $scope) {
            return $scope->getIdentifier();
        }, $this->toArray());
    }
}

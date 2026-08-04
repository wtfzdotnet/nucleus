<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Resolver;

use function get_class;

use LogicException;

use function sprintf;

use Wtfzdotnet\Nucleus\Resolver\Resolver;

class DefaultOrderedScopesNotPresent extends LogicException
{
    public static function notPresent(string $setting, Resolver $resolver): self
    {
        return new self(
            sprintf(
                'Expected to find default scopes for setting <%s>
                 with resolver <%s> no contexts were provided for the resolver',
                $setting,
                get_class($resolver),
            ),
        );
    }
}

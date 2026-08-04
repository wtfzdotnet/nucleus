<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Resolver;

use function get_class;

use LogicException;

use function sprintf;

use Wtfzdotnet\Nucleus\Resolver\Resolver;

class ExpectedContextNotFound extends LogicException
{
    public static function expectedContextPresent(string $setting, Resolver $resolver, string $contextClassName): self
    {
        return new self(
            sprintf(
                'Expected context <%s> to be present whilst trying to resolve setting <%s> with resolver <%s>',
                $contextClassName,
                $setting,
                get_class($resolver),
            ),
        );
    }
}

<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Resolver;

use function array_map;
use function get_class;
use function implode;

use LogicException;

use function sprintf;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Context\OrderedScopesContext;
use Wtfzdotnet\Nucleus\Context\ScopeContext;
use Wtfzdotnet\Nucleus\Resolver\Resolver;

class TooManyContextsForResolver extends LogicException
{
    public static function tooManyScopesContextsDefined(string $setting, Resolver $resolver, Contexts $contexts): self
    {
        return new self(
            sprintf(
                'Too many scope contexts were passed trying to resolve setting <%s> with resolver <%s>, got <%s>',
                $setting,
                get_class($resolver),
                implode(', ', array_map(static function (ScopeContext $scopeContext) {
                    return sprintf(
                        '%s<%s<%s>>',
                        get_class($scopeContext),
                        get_class($scopeContext->getScope()),
                        $scopeContext->getScope()->getIdentifier(),
                    );
                }, $contexts->toArray())),
            ),
        );
    }

    public static function tooManyOrderedContextsDefined(string $setting, Resolver $resolver, Contexts $contexts): self
    {
        return new self(
            sprintf(
                'Too many ordered contexts were passed trying to resolve setting <%s> with resolver <%s>, got <%s>',
                $setting,
                get_class($resolver),
                implode(', ', array_map(static function (OrderedScopesContext $orderScopesContext) {
                    return sprintf(
                        '%s<%s>',
                        get_class($orderScopesContext),
                        implode(',', $orderScopesContext->getOrderedScopes()->getOrder()),
                    );
                }, $contexts->toArray())),
            ),
        );
    }
}

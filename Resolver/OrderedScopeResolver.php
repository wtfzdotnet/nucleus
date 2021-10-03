<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Resolver;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Context\OrderedScopesContext;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Exception\Resolver\DefaultOrderedScopesNotPresent;
use Wtfzdotnet\Nucleus\Exception\Resolver\ExpectedContextNotFound;
use Wtfzdotnet\Nucleus\Exception\Resolver\TooManyContextsForResolver;
use Wtfzdotnet\Nucleus\Provider\Provider;

class OrderedScopeResolver implements Resolver
{
    protected Provider $provider;
    protected ?OrderedScopes $orderedScopes;

    public function __construct(
        Provider $provider,
        ?OrderedScopes $orderedScopes = null
    ) {
        $this->provider      = $provider;
        $this->orderedScopes = $orderedScopes;
    }

    public function resolve(string $setting, ?Contexts $contexts = null, ?Criteria $criteria = null)
    {
        if (! $contexts) {
            $contexts = $this->getDefaultContexts($setting);
        }

        if (! $criteria) {
            $criteria = Criteria::create();
        }

        if (! $contexts->hasContextByClassName(OrderedScopesContext::class)) {
            throw ExpectedContextNotFound::expectedContextPresent(
                $setting,
                $this,
                OrderedScopesContext::class
            );
        }

        $orderedScopeContexts = $contexts->findContextByClassName(OrderedScopesContext::class);

        if ($orderedScopeContexts->count() > 1) {
            throw TooManyContextsForResolver::tooManyOrderedContextsDefined(
                $setting,
                $this,
                $orderedScopeContexts
            );
        }

        $orderedScopeContext = $orderedScopeContexts->first();
        $order               = $orderedScopeContext->getOrderedScopes()->getOrder();

        $criteria->orWhere(
            Criteria::expr()->andX(
                Criteria::expr()->in('scope', $order),
                Criteria::expr()->eq('setting', $setting)
            )
        );

        $applicableSettings = $this->provider->find($criteria);

        foreach ($order as $scope) {
            foreach ($applicableSettings as $applicableSetting) {
                if ($applicableSetting['scope'] !== $scope) {
                    continue;
                }

                return $applicableSetting['value'];
            }
        }

        return null;
    }

    protected function getDefaultContexts(string $setting): Contexts
    {
        if (! $this->orderedScopes) {
            throw DefaultOrderedScopesNotPresent::notPresent($setting, $this);
        }

        return new Contexts([new OrderedScopesContext($this->orderedScopes)]);
    }
}

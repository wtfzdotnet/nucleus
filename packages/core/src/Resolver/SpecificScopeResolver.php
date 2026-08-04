<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Resolver;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Context\ScopeContext;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Exception\Resolver\TooManyContextsForResolver;
use Wtfzdotnet\Nucleus\Provider\Provider;
use Wtfzdotnet\Nucleus\Scope\Scope;
use Wtfzdotnet\Nucleus\Scope\SystemScope;

class SpecificScopeResolver implements Resolver
{
    protected Provider $provider;
    protected Scope $defaultScope;

    public function __construct(
        Provider $provider,
        ?Scope $defaultScope = null,
    ) {
        $this->provider = $provider;
        $this->defaultScope = $defaultScope ?? new SystemScope();
    }

    public function resolve(string $setting, ?Contexts $contexts = null, ?Criteria $criteria = null): Resolution
    {
        if (!$contexts) {
            $contexts = new Contexts();
        }

        if (!$criteria) {
            $criteria = Criteria::create();
        }

        if (!$contexts->hasContextByClassName(ScopeContext::class)) {
            $contexts->add(new ScopeContext($this->defaultScope));
        }

        $scopeContexts = $contexts->findContextByClassName(ScopeContext::class);

        if ($scopeContexts->count() > 1) {
            throw TooManyContextsForResolver::tooManyScopesContextsDefined(
                $setting,
                $this,
                $scopeContexts,
            );
        }

        /** @var ScopeContext $scopeContext */
        $scopeContext = $scopeContexts->first();

        $criteria->orWhere(
            Criteria::expr()->andX(
                Criteria::expr()->eq('scope', $scopeContext->getScope()->getIdentifier()),
                Criteria::expr()->eq('setting', $setting),
            ),
        );

        $applicableSettings = $this->provider->find($criteria);

        foreach ($applicableSettings as $applicableSetting) {
            return Resolution::resolved($applicableSetting['value'], $scopeContext->getScope());
        }

        return Resolution::abstain();
    }
}

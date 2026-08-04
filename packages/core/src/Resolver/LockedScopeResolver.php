<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Resolver;

use function array_reverse;
use function array_values;
use function count;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Context\OrderedScopesContext;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Exception\Resolver\DefaultOrderedScopesNotPresent;
use Wtfzdotnet\Nucleus\Exception\Resolver\ExpectedContextNotFound;
use Wtfzdotnet\Nucleus\Exception\Resolver\TooManyContextsForResolver;
use Wtfzdotnet\Nucleus\Provider\Provider;
use Wtfzdotnet\Nucleus\Scope\Scope;

class LockedScopeResolver implements Resolver
{
    protected Provider $provider;
    protected ?OrderedScopes $orderedScopes;

    public function __construct(
        Provider $provider,
        ?OrderedScopes $orderedScopes = null
    ) {
        $this->provider = $provider;
        $this->orderedScopes = $orderedScopes;
    }

    public function resolve(string $setting, ?Contexts $contexts = null, ?Criteria $criteria = null): Resolution
    {
        if (!$contexts) {
            $contexts = $this->getDefaultContexts($setting);
        }

        if (!$criteria) {
            $criteria = Criteria::create();
        }

        if (!$contexts->hasContextByClassName(OrderedScopesContext::class)) {
            throw ExpectedContextNotFound::expectedContextPresent(
                $setting,
                $this,
                OrderedScopesContext::class,
            );
        }

        $orderedScopeContexts = $contexts->findContextByClassName(OrderedScopesContext::class);

        if ($orderedScopeContexts->count() > 1) {
            throw TooManyContextsForResolver::tooManyOrderedContextsDefined(
                $setting,
                $this,
                $orderedScopeContexts,
            );
        }

        /** @var OrderedScopesContext $orderedScopeContext */
        $orderedScopeContext = $orderedScopeContexts->first();
        $orderedScopes = $orderedScopeContext->getOrderedScopes();
        $order = $orderedScopes->getOrder();

        $criteria->orWhere(
            Criteria::expr()->andX(
                Criteria::expr()->in('scope', $order),
                Criteria::expr()->eq('setting', $setting),
            ),
        );

        $applicableSettings = $this->provider->find($criteria);

        /** @var Scope[] $scopesInOrder */
        $scopesInOrder = array_values($orderedScopes->toArray());
        $reversedScopes = array_reverse($scopesInOrder);

        // Check for locked parent scope settings from top of hierarchy down
        foreach ($reversedScopes as $scopeObject) {
            foreach ($applicableSettings as $applicableSetting) {
                if (
                    $applicableSetting['scope'] === $scopeObject->getIdentifier()
                    && !empty($applicableSetting['locked'])
                ) {
                    return Resolution::resolved($applicableSetting['value'], $scopeObject);
                }
            }
        }

        // Standard leaf-first fallback
        $matchedIndex = null;
        $matchedScope = null;
        $matchedValue = null;

        foreach ($scopesInOrder as $index => $scopeObject) {
            foreach ($applicableSettings as $applicableSetting) {
                if ($applicableSetting['scope'] !== $scopeObject->getIdentifier()) {
                    continue;
                }

                $matchedIndex = $index;
                $matchedScope = $scopeObject;
                $matchedValue = $applicableSetting['value'];

                break 2;
            }
        }

        if ($matchedIndex === null) {
            return Resolution::abstain();
        }

        $inherited = [];
        for ($i = $matchedIndex + 1; $i < count($scopesInOrder); ++$i) {
            $ancestorScope = $scopesInOrder[$i];

            foreach ($applicableSettings as $applicableSetting) {
                if ($applicableSetting['scope'] !== $ancestorScope->getIdentifier()) {
                    continue;
                }

                $inherited[] = ['scope' => $ancestorScope, 'value' => $applicableSetting['value']];

                break;
            }
        }

        return Resolution::resolved($matchedValue, $matchedScope, null, $inherited);
    }

    protected function getDefaultContexts(string $setting): Contexts
    {
        if (!$this->orderedScopes) {
            throw DefaultOrderedScopesNotPresent::notPresent($setting, $this);
        }

        return new Contexts([new OrderedScopesContext($this->orderedScopes)]);
    }
}

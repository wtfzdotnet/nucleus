<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Resolver;

use Doctrine\Common\Collections\Expr\ClosureExpressionVisitor;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Context\SubjectContext;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Exception\Resolver\ExpectedContextNotFound;
use Wtfzdotnet\Nucleus\Rule\RuleSet;

/**
 * Resolves a value through a two-stage lookup:
 *  1. delegate to $ruleSetResolver (typically an OrderedScopeResolver) to find *which*
 *     RuleSet applies for $ruleSetSetting - this is how a merchant/partner-specific
 *     override of the rule table falls out of the existing scope-fallback machinery,
 *     not new logic.
 *  2. evaluate that RuleSet's rules, in order, against a required SubjectContext (e.g.
 *     transaction data, or another setting's resolved value), returning the first
 *     matching rule's value, or the RuleSet's default if none match.
 */
final class RuleResolver implements Resolver
{
    private Resolver $ruleSetResolver;
    private string $ruleSetSetting;

    public function __construct(Resolver $ruleSetResolver, string $ruleSetSetting)
    {
        $this->ruleSetResolver = $ruleSetResolver;
        $this->ruleSetSetting = $ruleSetSetting;
    }

    public function resolve(string $setting, ?Contexts $contexts = null, ?Criteria $criteria = null): Resolution
    {
        $ruleSetResolution = $this->ruleSetResolver->resolve($this->ruleSetSetting, $contexts, $criteria);

        if (!$ruleSetResolution->isResolved() || !$ruleSetResolution->getValue() instanceof RuleSet) {
            return Resolution::abstain();
        }

        $ruleSet = $ruleSetResolution->getValue();
        $inherited = $ruleSetResolution->getInherited();

        if ($contexts === null || !$contexts->hasContextByClassName(SubjectContext::class)) {
            throw ExpectedContextNotFound::expectedContextPresent($setting, $this, SubjectContext::class);
        }

        /** @var SubjectContext $subjectContext */
        $subjectContext = $contexts->findContextByClassName(SubjectContext::class)->first();
        $subject = $subjectContext->getSubject();

        $visitor = new ClosureExpressionVisitor();

        foreach ($ruleSet->getRules() as $rule) {
            $matcher = $visitor->dispatch($rule->getCondition());

            if ($matcher($subject)) {
                return Resolution::resolved(
                    $rule->getValue(),
                    $ruleSetResolution->getMatchedScope(),
                    $rule,
                    $inherited,
                );
            }
        }

        return Resolution::resolved($ruleSet->getDefault(), $ruleSetResolution->getMatchedScope(), null, $inherited);
    }
}

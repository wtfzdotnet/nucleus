<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Resolver;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Context\OrderedScopesContext;
use Wtfzdotnet\Nucleus\Context\SubjectContext;
use Wtfzdotnet\Nucleus\Exception\Resolver\ExpectedContextNotFound;
use Wtfzdotnet\Nucleus\Resolver\OrderedScopeResolver;
use Wtfzdotnet\Nucleus\Resolver\RuleResolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Tests\Provider;

/**
 * @internal
 *
 * @coversNothing
 */
final class RuleResolverTest extends TestCase
{
    use Provider;

    private RuleResolver $ruleResolver;
    private OrderedScopes $orderedScopes;

    protected function setUp(): void
    {
        parent::setUp();

        $defaultScope = new DefaultScope();
        $this->orderedScopes = new OrderedScopes([$defaultScope]);

        $ruleSetResolver = new OrderedScopeResolver($this->getGatewayRoutingRuleProvider());
        $this->ruleResolver = new RuleResolver($ruleSetResolver, 'payment.gateway_routing.ruleset');
    }

    public function testMatchingRuleWins(): void
    {
        $contexts = new Contexts([
            new OrderedScopesContext($this->orderedScopes),
            new SubjectContext(['amount' => 6000]),
        ]);

        $result = $this->ruleResolver->resolve('payment.gateway_routing', $contexts);

        self::assertTrue($result->isResolved());
        self::assertEquals('gateway_b', $result->getValue());
        self::assertNotNull($result->getMatchedRule());
    }

    public function testFallsThroughToDefault(): void
    {
        $contexts = new Contexts([
            new OrderedScopesContext($this->orderedScopes),
            new SubjectContext(['amount' => 100]),
        ]);

        $result = $this->ruleResolver->resolve('payment.gateway_routing', $contexts);

        self::assertTrue($result->isResolved());
        self::assertEquals('gateway_a', $result->getValue());
        self::assertNull($result->getMatchedRule());
    }

    public function testMissingSubjectContextThrows(): void
    {
        $contexts = new Contexts([
            new OrderedScopesContext($this->orderedScopes),
        ]);

        $this->expectException(ExpectedContextNotFound::class);
        $this->ruleResolver->resolve('payment.gateway_routing', $contexts);
    }

    public function testAbstainsWhenStage1LookupFails(): void
    {
        $ruleSetResolver = new OrderedScopeResolver($this->getFooBarProvider());
        $ruleResolver = new RuleResolver($ruleSetResolver, 'no_such_ruleset');

        $contexts = new Contexts([
            new OrderedScopesContext($this->orderedScopes),
            new SubjectContext(['amount' => 6000]),
        ]);

        $result = $ruleResolver->resolve('payment.gateway_routing', $contexts);

        self::assertFalse($result->isResolved());
    }
}

<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Resolver;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Context\DefaultContext;
use Wtfzdotnet\Nucleus\Context\OrderedScopesContext;
use Wtfzdotnet\Nucleus\Exception\Resolver\DefaultOrderedScopesNotPresent;
use Wtfzdotnet\Nucleus\Exception\Resolver\ExpectedContextNotFound;
use Wtfzdotnet\Nucleus\Exception\Resolver\TooManyContextsForResolver;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Resolver\OrderedScopeResolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\ViewScope;
use Wtfzdotnet\Nucleus\Scope\WebsiteScope;
use Wtfzdotnet\Nucleus\Tests\Provider;

class OrderedScopeResolverTest extends TestCase
{
    use Provider;

    private ArrayProvider $arrayProvider;
    private DefaultScope $defaultScope;
    private WebsiteScope $websiteScope;
    private ViewScope $viewScope;
    private OrderedScopes $orderedScopes;
    private OrderedScopeResolver $orderedScopeResolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->arrayProvider = $this->getFooBarProvider();

        $this->defaultScope  = new DefaultScope();
        $this->websiteScope  = new WebsiteScope($this->defaultScope);
        $this->viewScope     = new ViewScope($this->websiteScope);
        $this->orderedScopes = new OrderedScopes([
            $this->viewScope,
            $this->websiteScope,
            $this->defaultScope,
        ]);

        $this->orderedScopeResolver = new OrderedScopeResolver($this->arrayProvider);
    }

    public function testPriority(): void
    {
        $result = $this->orderedScopeResolver->resolve('foo', new Contexts([
            new OrderedScopesContext($this->orderedScopes),
        ]));

        $this->assertEquals('bazbaz', $result);
    }

    public function testPriorityIgnoresViewLevel(): void
    {
        $result = $this->orderedScopeResolver->resolve('scope_specific_setting', new Contexts([
            new OrderedScopesContext($this->orderedScopes),
        ]));

        $this->assertEquals(1, $result);
    }

    public function testMissingScopeThrowsException(): void
    {
        $this->expectException(ExpectedContextNotFound::class);
        $this->orderedScopeResolver->resolve('scope_specific_setting', new Contexts([
            new DefaultContext(),
        ]));
    }

    public function testTooManyScopesThrowsException(): void
    {
        $this->expectException(TooManyContextsForResolver::class);
        $this->orderedScopeResolver->resolve('scope_specific_setting', new Contexts([
            new OrderedScopesContext($this->orderedScopes),
            new OrderedScopesContext($this->orderedScopes),
        ]));
    }

    public function testWithDefaultScopes(): void
    {
        $orderedScopeResolver = new OrderedScopeResolver($this->arrayProvider, $this->orderedScopes);
        $value                = $orderedScopeResolver->resolve('scope_specific_setting');

        $this->assertEquals(1, $value);
    }

    public function testWithoutDefaultScopesThrowsException(): void
    {
        $this->expectException(DefaultOrderedScopesNotPresent::class);
        $orderedScopeResolver = new OrderedScopeResolver($this->arrayProvider);
        $value                = $orderedScopeResolver->resolve('scope_specific_setting');

        $this->assertEquals(1, $value);
    }

    // @todo this should really start throwing exceptions in future
    public function testNonResolvableValueReturnsNull(): void
    {
        $orderedScopeResolver = new OrderedScopeResolver($this->arrayProvider, $this->orderedScopes);
        $value                = $orderedScopeResolver->resolve('non_existant_setting');

        $this->assertEquals(null, $value);
    }
}

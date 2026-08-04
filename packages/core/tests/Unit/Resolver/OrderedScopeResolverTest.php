<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Resolver;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Collection\Records;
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

/**
 * @internal
 *
 * @coversNothing
 */
final class OrderedScopeResolverTest extends TestCase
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

        $this->defaultScope = new DefaultScope();
        $this->websiteScope = new WebsiteScope($this->defaultScope);
        $this->viewScope = new ViewScope($this->websiteScope);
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

        self::assertTrue($result->isResolved());
        self::assertEquals('bazbaz', $result->getValue());
        self::assertSame($this->viewScope, $result->getMatchedScope());
        self::assertEquals([
            ['scope' => $this->websiteScope, 'value' => 'baz'],
            ['scope' => $this->defaultScope, 'value' => 'bar'],
        ], $result->getInherited());
    }

    public function testPriorityIgnoresViewLevel(): void
    {
        $result = $this->orderedScopeResolver->resolve('scope_specific_setting', new Contexts([
            new OrderedScopesContext($this->orderedScopes),
        ]));

        self::assertTrue($result->isResolved());
        self::assertEquals(1, $result->getValue());
        self::assertSame($this->websiteScope, $result->getMatchedScope());
        self::assertEquals([
            ['scope' => $this->defaultScope, 'value' => 0],
        ], $result->getInherited());
    }

    public function testInheritedIsEmptyWhenMatchedScopeIsLeastSpecific(): void
    {
        $arrayProvider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'only_default', 'value' => 'default-value'],
        ]));

        $resolver = new OrderedScopeResolver($arrayProvider);
        $result = $resolver->resolve('only_default', new Contexts([
            new OrderedScopesContext($this->orderedScopes),
        ]));

        self::assertTrue($result->isResolved());
        self::assertEquals('default-value', $result->getValue());
        self::assertSame($this->defaultScope, $result->getMatchedScope());
        self::assertEquals([], $result->getInherited());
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
        $result = $orderedScopeResolver->resolve('scope_specific_setting');

        self::assertTrue($result->isResolved());
        self::assertEquals(1, $result->getValue());
    }

    public function testWithoutDefaultScopesThrowsException(): void
    {
        $this->expectException(DefaultOrderedScopesNotPresent::class);
        $orderedScopeResolver = new OrderedScopeResolver($this->arrayProvider);
        $orderedScopeResolver->resolve('scope_specific_setting');
    }

    public function testNonResolvableValueAbstains(): void
    {
        $orderedScopeResolver = new OrderedScopeResolver($this->arrayProvider, $this->orderedScopes);
        $result = $orderedScopeResolver->resolve('non_existant_setting');

        self::assertFalse($result->isResolved());
        self::assertNull($result->getValue());
    }
}

<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Resolver;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Context\DefaultContext;
use Wtfzdotnet\Nucleus\Context\ScopeContext;
use Wtfzdotnet\Nucleus\Exception\Resolver\TooManyContextsForResolver;
use Wtfzdotnet\Nucleus\Resolver\SpecificScopeResolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\SystemScope;
use Wtfzdotnet\Nucleus\Tests\Provider;

class SpecificScopeResolverTest extends TestCase
{
    use Provider;

    public function testSpecificScope(): void
    {
        $arrayProvider = $this->getFooBarProvider();

        $defaultScope = new DefaultScope();
        $resolver     = new SpecificScopeResolver($arrayProvider, $defaultScope);

        $result = $resolver->resolve('foo');
        $this->assertEquals('bar', $result);
    }

    public function testNonExistantScopeIsNull(): void
    {
        $arrayProvider = $this->getFooBarProvider();

        $defaultScope = new SystemScope();
        $resolver     = new SpecificScopeResolver($arrayProvider, $defaultScope);

        $result = $resolver->resolve('foo');
        $this->assertEquals(null, $result);
    }

    public function testTooManyScopesException(): void
    {
        $this->expectException(TooManyContextsForResolver::class);

        $arrayProvider = $this->getFooBarProvider();

        $defaultScope = new DefaultScope();
        $resolver     = new SpecificScopeResolver($arrayProvider, $defaultScope);

        $resolver->resolve(
            'foo',
            new Contexts([
                new ScopeContext($defaultScope),
                new ScopeContext($defaultScope),
            ])
        );
    }
}

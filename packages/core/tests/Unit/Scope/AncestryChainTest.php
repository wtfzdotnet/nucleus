<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Scope;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\ViewScope;
use Wtfzdotnet\Nucleus\Scope\WebsiteScope;

/**
 * @internal
 *
 * @coversNothing
 */
final class AncestryChainTest extends TestCase
{
    public function testGetAncestryChainRecursesParents(): void
    {
        $defaultScope = new DefaultScope();
        $websiteScope = new WebsiteScope($defaultScope);
        $viewScope = new ViewScope($websiteScope);

        $chain = $viewScope->getAncestryChain();

        self::assertCount(3, $chain);
        self::assertSame($viewScope, $chain[0]);
        self::assertSame($websiteScope, $chain[1]);
        self::assertSame($defaultScope, $chain[2]);
    }

    public function testOrderedScopesFromLeafScope(): void
    {
        $defaultScope = new DefaultScope();
        $websiteScope = new WebsiteScope($defaultScope);
        $viewScope = new ViewScope($websiteScope);

        $orderedScopes = OrderedScopes::fromLeafScope($viewScope);

        self::assertEquals(['view', 'website', 'default'], $orderedScopes->getOrder());
    }
}

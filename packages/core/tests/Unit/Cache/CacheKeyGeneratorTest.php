<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Cache;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Cache\CacheKeyGenerator;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

/**
 * @internal
 *
 * @coversNothing
 */
final class CacheKeyGeneratorTest extends TestCase
{
    private CacheKeyGenerator $generator;

    protected function setUp(): void
    {
        $this->generator = new CacheKeyGenerator();
    }

    public function testIdenticalCriteriaProducesSameKey(): void
    {
        $c1 = Criteria::create();
        $c1->andWhere(Criteria::expr()->eq('setting', 'foobar'));
        $c1->andWhere(Criteria::expr()->eq('scope', 'website'));

        $c2 = Criteria::create();
        $c2->andWhere(Criteria::expr()->eq('setting', 'foobar'));
        $c2->andWhere(Criteria::expr()->eq('scope', 'website'));

        self::assertSame($this->generator->generate($c1), $this->generator->generate($c2));
    }

    public function testUnorderedArrayValuesProduceSameKey(): void
    {
        $c1 = Criteria::create();
        $c1->andWhere(Criteria::expr()->in('scope', ['alpha', 'beta']));

        $c2 = Criteria::create();
        $c2->andWhere(Criteria::expr()->in('scope', ['beta', 'alpha']));

        self::assertSame($this->generator->generate($c1), $this->generator->generate($c2));
    }

    public function testDifferentCriteriaProducesDifferentKey(): void
    {
        $c1 = Criteria::create();
        $c1->andWhere(Criteria::expr()->eq('setting', 'foobar'));

        $c2 = Criteria::create();
        $c2->andWhere(Criteria::expr()->eq('setting', 'foobaz'));

        self::assertNotEquals($this->generator->generate($c1), $this->generator->generate($c2));
    }

    public function testOrderingAndLimitVariationsChangeKey(): void
    {
        $c1 = Criteria::create()->setMaxResults(10);
        $c2 = Criteria::create()->setMaxResults(20);

        self::assertNotEquals($this->generator->generate($c1), $this->generator->generate($c2));
    }
}

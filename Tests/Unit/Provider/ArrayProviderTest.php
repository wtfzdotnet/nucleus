<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Tests\Provider;

use function array_values;

class ArrayProviderTest extends TestCase
{
    use Provider;

    public function testFindByCriteria(): void
    {
        $arrayProvider = $this->getFooBarProvider();

        $criteria = Criteria::create();
        $criteria->andWhere(Criteria::expr()->contains('setting', 'foobaz'));

        $value    = $arrayProvider->find($criteria);
        $settings = array_values($value->toArray());

        $this->assertEquals([
            ['scope' => 'default', 'setting' => 'foobaz', 'value' => 'barbar'],
            ['scope' => 'website', 'setting' => 'foobaz', 'value' => 'bazbar'],
            ['scope' => 'view', 'setting' => 'foobaz', 'value' => 'bazbar'],
        ], $settings);
    }

    public function testFindByCriteriaSpecific(): void
    {
        $arrayProvider = $this->getFooBarProvider();

        $criteria = Criteria::create();
        $criteria->andWhere(
            Criteria::expr()->andX(
                Criteria::expr()->eq('setting', 'foobaz'),
                Criteria::expr()->eq('scope', 'view')
            )
        );

        $value    = $arrayProvider->find($criteria);
        $settings = array_values($value->toArray());

        $this->assertEquals([
            ['scope' => 'view', 'setting' => 'foobaz', 'value' => 'bazbar'],
        ], $settings);
    }
}

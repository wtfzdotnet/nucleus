<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use function array_values;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;

/**
 * @internal
 *
 * @coversNothing
 */
final class ArrayProviderWriterTest extends TestCase
{
    public function testSaveAppendsAndIsFindable(): void
    {
        $provider = new ArrayProvider(new Records());

        $provider->save(['scope' => 'default', 'setting' => 'foo', 'value' => 'bar']);

        $criteria = Criteria::create();
        $criteria->andWhere(Criteria::expr()->eq('setting', 'foo'));

        $result = array_values($provider->find($criteria)->toArray());

        self::assertEquals([
            ['scope' => 'default', 'setting' => 'foo', 'value' => 'bar'],
        ], $result);
    }

    public function testDeleteRemovesOnlyMatchingRows(): void
    {
        $provider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'foo', 'value' => 'bar'],
            ['scope' => 'website', 'setting' => 'foo', 'value' => 'baz'],
        ]));

        $criteria = Criteria::create();
        $criteria->andWhere(Criteria::expr()->eq('scope', 'default'));
        $provider->delete($criteria);

        $remaining = array_values($provider->find(Criteria::create())->toArray());

        self::assertEquals([
            ['scope' => 'website', 'setting' => 'foo', 'value' => 'baz'],
        ], $remaining);
    }
}

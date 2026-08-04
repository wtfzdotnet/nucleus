<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Model;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Model\ResolvedSetting;
use Wtfzdotnet\Nucleus\Resolver\Resolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\WebsiteScope;

/**
 * @internal
 *
 * @coversNothing
 */
final class ResolvedSettingTest extends TestCase
{
    public function testConstructionAndGetters(): void
    {
        $resolver = $this->createMock(Resolver::class);
        $attempted = [$this->createMock(Resolver::class)];
        $matchedScope = new DefaultScope();

        $resolved = new ResolvedSetting('value', $resolver, $attempted, $matchedScope, null, [], false);

        self::assertSame('value', $resolved->getValue());
        self::assertSame($resolver, $resolved->getResolvedBy());
        self::assertSame($attempted, $resolved->getAttemptedResolvers());
        self::assertTrue($resolved->wasResolved());
        self::assertSame($matchedScope, $resolved->getMatchedScope());
        self::assertNull($resolved->getMatchedRule());
        self::assertSame([], $resolved->getInherited());
        self::assertFalse($resolved->isSensitive());
    }

    public function testWasResolvedIsFalseWithoutResolvedBy(): void
    {
        $resolved = new ResolvedSetting(null, null);

        self::assertFalse($resolved->wasResolved());
    }

    public function testToAuditArrayPassesThroughWhenNotSensitive(): void
    {
        $resolver = $this->createMock(Resolver::class);
        $ancestorScope = new WebsiteScope();

        $resolved = new ResolvedSetting(
            'secret-ish-but-not-flagged',
            $resolver,
            [],
            new DefaultScope(),
            null,
            [['scope' => $ancestorScope, 'value' => 'ancestor-value']],
            false,
        );

        $audit = $resolved->toAuditArray();

        self::assertSame('secret-ish-but-not-flagged', $audit['value']);
        self::assertSame('ancestor-value', $audit['inherited'][0]['value']);
    }

    public function testToAuditArrayRedactsWhenSensitive(): void
    {
        $resolver = $this->createMock(Resolver::class);
        $ancestorScope = new WebsiteScope();

        $resolved = new ResolvedSetting(
            'api-secret',
            $resolver,
            [],
            new DefaultScope(),
            null,
            [['scope' => $ancestorScope, 'value' => 'ancestor-secret']],
            true,
        );

        $audit = $resolved->toAuditArray();

        self::assertNotSame('api-secret', $audit['value']);
        self::assertNotSame('ancestor-secret', $audit['inherited'][0]['value']);
    }
}

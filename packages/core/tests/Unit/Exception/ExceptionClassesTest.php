<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Exception;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Exception\Encryption\DecryptionFailed;
use Wtfzdotnet\Nucleus\Exception\Encryption\InvalidKey;
use Wtfzdotnet\Nucleus\Exception\Encryption\UnknownKey;
use Wtfzdotnet\Nucleus\Exception\Registry\DuplicateDefinition;
use Wtfzdotnet\Nucleus\Exception\Resolver\DefaultOrderedScopesNotPresent;
use Wtfzdotnet\Nucleus\Exception\Resolver\ExpectedContextNotFound;
use Wtfzdotnet\Nucleus\Exception\Resolver\TooManyContextsForResolver;
use Wtfzdotnet\Nucleus\Exception\Service\SettingNotRegistered;
use Wtfzdotnet\Nucleus\Exception\Service\SettingNotWritable;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Resolver\OrderedScopeResolver;

/**
 * @internal
 *
 * @coversNothing
 */
final class ExceptionClassesTest extends TestCase
{
    public function testExceptionFactoryConstructors(): void
    {
        $e1 = SettingNotRegistered::forIdentifier('foo');
        self::assertStringContainsString('foo', $e1->getMessage());

        $e2 = SettingNotWritable::forIdentifier('bar');
        self::assertStringContainsString('bar', $e2->getMessage());

        $e3 = DuplicateDefinition::forIdentifier('baz');
        self::assertStringContainsString('baz', $e3->getMessage());

        $e4 = DefaultOrderedScopesNotPresent::notPresent('foo', new OrderedScopeResolver(new ArrayProvider(new Records([]))));
        self::assertNotEmpty($e4->getMessage());

        $e5 = ExpectedContextNotFound::expectedContextPresent('foo', new OrderedScopeResolver(new ArrayProvider(new Records([]))), 'SomeClass');
        self::assertStringContainsString('SomeClass', $e5->getMessage());

        $resolver = new OrderedScopeResolver(new ArrayProvider(new Records([])));
        $e6 = TooManyContextsForResolver::tooManyOrderedContextsDefined('foo', $resolver, new Contexts([]));
        self::assertNotEmpty($e6->getMessage());

        $e7 = InvalidKey::wrongLength(16, 32);
        self::assertStringContainsString('16', $e7->getMessage());

        $e8 = UnknownKey::forId('key-x');
        self::assertStringContainsString('key-x', $e8->getMessage());

        $e9 = DecryptionFailed::authenticationFailed('key-y');
        self::assertStringContainsString('key-y', $e9->getMessage());
    }
}

<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Scope;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Options;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\NamedScope;
use Wtfzdotnet\Nucleus\Scope\SystemScope;
use Wtfzdotnet\Nucleus\Scope\ViewScope;
use Wtfzdotnet\Nucleus\Scope\WebsiteScope;
use Wtfzdotnet\Nucleus\Tests\Provider;

/**
 * @internal
 *
 * @coversNothing
 */
final class NamedScopeTest extends TestCase
{
    use Provider;

    public function testNamedScopes(): void
    {
        $callback = static function (NamedScope $scope) {
            return [
                'identifier' => $scope->getIdentifier(),
                'label' => $scope->getLabel(),
                'options' => $scope->getOptions(),
                'parent_scope' => $scope->getParentScope(),
                'translation_key' => $scope->getTranslationKey(),
            ];
        };

        $defaultScope = new DefaultScope();
        $websiteScope = new WebsiteScope($defaultScope);
        $viewScope = new ViewScope($websiteScope);

        $scopes = [
            new SystemScope(),
            $defaultScope,
            $websiteScope,
            $viewScope,
        ];

        $expectations = [
            [
                'identifier' => 'system',
                'label' => 'System',
                'options' => new Options(),
                'parent_scope' => null,
                'translation_key' => 'nucleus.scope.system',
            ],
            [
                'identifier' => 'default',
                'label' => 'Default',
                'options' => new Options(),
                'parent_scope' => null,
                'translation_key' => 'nucleus.scope.default',
            ],
            [
                'identifier' => 'website',
                'label' => 'Website',
                'options' => new Options(),
                'parent_scope' => $defaultScope,
                'translation_key' => 'nucleus.scope.website',
            ],
            [
                'identifier' => 'view',
                'label' => 'View',
                'options' => new Options(),
                'parent_scope' => $websiteScope,
                'translation_key' => 'nucleus.scope.view',
            ],
        ];

        foreach ($expectations as $index => $expectation) {
            $parsed = $callback($scopes[$index]);

            foreach ($expectation as $key => $value) {
                self::assertEquals($value, $parsed[$key]);
            }
        }
    }
}

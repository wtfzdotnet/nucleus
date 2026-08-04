<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__ . '/packages/core/src')
    ->in(__DIR__ . '/packages/core/tests')
    ->in(__DIR__ . '/packages/intl-country/src')
    ->in(__DIR__ . '/packages/intl-country/tests')
    ->in(__DIR__ . '/packages/intl-currency/src')
    ->in(__DIR__ . '/packages/intl-currency/tests');

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PSR12' => true,
        '@PSR12:risky' => true,
        '@PhpCsFixer' => true,
        '@PhpCsFixer:risky' => true,
        // Explicit, on top of the presets above, to guarantee these hold even if a future
        // preset revision drops them - this is the "Doctrine-flavoured strictness" carried
        // forward from the coding-standard this project used before switching to php-cs-fixer.
        'declare_strict_types' => true,
        'strict_comparison' => true,
        'strict_param' => true,
        'no_unused_imports' => true,
        'ordered_imports' => ['sort_algorithm' => 'alpha'],
        'global_namespace_import' => [
            'import_classes' => true,
            'import_constants' => true,
            'import_functions' => true,
        ],
        'phpdoc_align' => ['align' => 'left'],
        'yoda_style' => false,
        // Left off deliberately: several tests intentionally use assertEquals for
        // value-equality on freshly-constructed objects (e.g. `new Options()`) that are
        // never the same instance as the actual value - rewriting those to assertSame
        // would break the test, not just its style.
        'php_unit_strict' => false,
        'concat_space' => ['spacing' => 'one'],
        // Deliberately excludes 'parameters' (and 'match', which we don't use): trailing
        // commas in a parameter *definition* list are PHP 8.0+ only syntax and would break
        // the PHP 7.4 floor this library targets. 'arguments' (call sites) is fine - that's
        // been valid since PHP 7.3.
        'trailing_comma_in_multiline' => ['elements' => ['arrays', 'arguments']],
    ])
    ->setFinder($finder);

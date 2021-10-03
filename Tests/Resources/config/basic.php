<?php

declare(strict_types=1);

return [
    [
        'type' => '@todo',
        'label' => 'Default currency',
        'comment' => 'Default currency to use',
        'resolvers' => [
            [
                'type' => 'setting',
                'scope' => 'merchant',
                'setting' => 'system.default_currency',
                'contexts' => [],
            ],
            [
                'type' => 'setting',
                'scope' => 'default',
                'setting' => 'system.default_currency',
                'contexts' => [],
            ],
        ],
        'contexts' => [],
        'scope' => 'default',
        'identifier' => 'system.default_currency',
        'data' => [
            'default' => 'EUR',
            'type' => CurrencyClass::class,
            'provider' => CurrencyProviderClass::class,
        ],
        'depends' => [
            [
                'type' => 'feature_flag',
                'identifier' => 'system.currencies',
                'value' => true,
            ],
            [
                'type' => 'setting',
                'identifier' => 'merchant.allowed_currencies',
            ],
        ],
    ],
];
/**
$configuration = new ConfigurationService();
$configuration->addContexts([LanguageContext, AllianceContext, MerchantContext, ])
$configuration->get('system.currencies');
$configuration->get('system.currencies', OrContext(
  ContextA::class,
  ContextB::class
));
$configuration->get('system.currencies', OrContext(
  AndContext([
    ContextA::class,
    ContextB::class
  ]),
  ContextC::class
));
**/

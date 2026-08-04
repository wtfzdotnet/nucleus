# Getting Started with Nucleus

**Nucleus** is an extensible, high-performance configuration and feature-flag resolution library built for PHP 7.4+.

## Installation

Install Nucleus core package via Composer:

```bash
composer require wtfzdotnet/nucleus
```

If you require internationalized country or currency setting providers, install the optional extensions:

```bash
composer require wtfzdotnet/nucleus-intl-country
composer require wtfzdotnet/nucleus-intl-currency
```

## Basic Usage

Here is a simple example declaring a setting definition, writing a value to an array provider, and resolving it via `ConfigurationService`:

```php
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Resolver\OrderedScopeResolver;
use Wtfzdotnet\Nucleus\Service\ConfigurationService;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

// 1. Declare Setting Definition
$registry = new SettingRegistry();
$siteNameDef = new SettingDefinition('site.name', 'Website Name', new StringSetting());
$registry->add($siteNameDef);

// 2. Storage Provider
$provider = new ArrayProvider(new Records([
    ['scope' => 'default', 'setting' => 'site.name', 'value' => 'My Nucleus Store'],
]));

// 3. Configure Resolver & Service
$resolver = new OrderedScopeResolver($provider);
$service = new ConfigurationService($registry, [$resolver], $provider);

// 4. Resolve Value
$value = $service->get('site.name'); // Returns "My Nucleus Store"
```

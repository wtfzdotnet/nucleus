# Nucleus

[![Latest Stable Version](https://img.shields.io/github/v/release/wtfzdotnet/nucleus?include_prereleases)](https://github.com/wtfzdotnet/nucleus/releases)
[![Build Status](https://github.com/wtfzdotnet/nucleus/actions/workflows/ci.yml/badge.svg)](https://github.com/wtfzdotnet/nucleus/actions/workflows/ci.yml)
[![License](https://img.shields.io/github/license/wtfzdotnet/nucleus)](LICENSE)
[![PHP Version](https://img.shields.io/badge/PHP-7.4%20%7C%208.0%20%7C%208.1%20%7C%208.2%20%7C%208.3%20%7C%208.4%20%7C%208.5-8892BF.svg)](composer.json)

**Nucleus** is an extensible, high-performance configuration and feature-flag resolution engine for PHP 7.4+. Built on **Hexagonal Architecture (Ports and Adapters)**, Nucleus provides multi-tenant scope inheritance, field-level AEAD encryption, PSR-16 tag-aware caching, PSR-14 event dispatching, and PSR-3 audit logging.

---

## Key Features

- 🏗️ **Hexagonal Architecture**: Clean separation between core domain contracts, resolvers, providers, and storage ports.
- 🌳 **Multi-Tenant Scope Hierarchy**: Hierarchical scope resolution (`Global -> Website -> Store -> User`) with scope ancestry traversal and parent-enforced setting locks (`LockedScopeResolver`).
- 🔒 **Sodium AEAD Field Encryption**: Libsodium XChaCha20-Poly1305 AEAD encryption with AAD context binding (`{scope}:{setting}`) and background key rotation tooling (`Reencryptor`).
- ⚡ **PSR-16 Tag-Aware Caching**: Targeted scope/setting cache tag invalidation (`setWithTags`, `invalidateTags`).
- 📡 **PSR-14 Events & PSR-3 Auditing**: `EventDispatchingWriter` for decoupled mutation hooks and `AuditingWriter` with automatic redaction of sensitive values (`***REDACTED***`).
- 💾 **Relational Storage & Batching**: `PdoProvider` supporting SQLite, MySQL, PostgreSQL, and SQL Server with atomic `BatchWriter` transactions.
- 🧱 **Composition Decorators**: Wrap `Writer` and `Provider` ports cleanly without unpolluting domain models.

---

## Quickstart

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

---

## Documentation Site (VitePress)

Nucleus comes with an interactive documentation site powered by **VitePress** and **Mermaid**.

### 🚀 Running the Documentation Server

Point your browser to **[http://localhost:5173](http://localhost:5173)** after launching one of the following commands:

```bash
# 1. Run local dev documentation server via Composer
composer docs

# 2. Run documentation server inside Docker container
composer docs:up

# 3. Build production static documentation bundle
composer docs:build
```

### 📚 Documentation Guides
- [**Getting Started**](docs/guide/getting-started.md): Installation and basic usage.
- [**Core Architecture**](docs/guide/architecture.md): Hexagonal architecture, ports & adapters, composition decorators.
- [**Encryption & Caching**](docs/guide/encryption-and-caching.md): Sodium AEAD XChaCha20-Poly1305 encryption, AAD binding, and PSR-16 tag-aware caching.
- [**Validation & Events**](docs/guide/validation-and-events.md): `ValidatingWriter`, PSR-14 event bus, and PSR-3 audit logging.
- [**Multi-Tenancy & Locking**](docs/guide/multi-tenancy-and-locking.md): Scope ancestry chains and `LockedScopeResolver`.
- [**Database & Persistence**](docs/guide/persistence-adapters.md): `PdoProvider` schema creation and transactional `BatchWriter`.
- [**Scenario Test Suites**](packages/core/tests/Integration/Scenarios): Executable integration test scenarios (`MagentoWebshopHierarchyTest`, `MultiTenantEnterpriseSaaSScenarioTest`, `UserProfileAndLocalePreferencesTest`).

---

## Testing & Quality

Run full test suite and quality tools:

```bash
# Run unit & integration test suite in PHP 8.5 Docker container
composer test:85

# Run test suite with PCOV HTML code coverage report
composer test:coverage:html

# Run PHP-CS-Fixer code style fixer
composer cs-fix

# Run Psalm static analysis (Level 1)
composer psalm
```

---

## License

Nucleus is open-sourced software licensed under the [MIT License](LICENSE).

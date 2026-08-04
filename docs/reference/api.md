# Core API Reference

## Key Interfaces & Classes

| Class / Interface | Namespace | Description |
| :--- | :--- | :--- |
| `ConfigurationService` | `Wtfzdotnet\Nucleus\Service` | Primary entry point for reading & setting configuration values. |
| `SettingDefinition` | `Wtfzdotnet\Nucleus\Definition` | Declarative schema definition for a single setting. |
| `SettingRegistry` | `Wtfzdotnet\Nucleus\Registry` | Central registry storing all active `SettingDefinition` instances. |
| `Provider` | `Wtfzdotnet\Nucleus\Provider` | Read port for finding setting records (`find(Criteria $criteria)`). |
| `Writer` | `Wtfzdotnet\Nucleus\Provider` | Write port for persisting setting records (`save(array $record)`). |
| `BatchWriter` | `Wtfzdotnet\Nucleus\Provider` | Batch write port for transactionally saving multiple setting records. |
| `Resolver` | `Wtfzdotnet\Nucleus\Resolver` | Strategy port for scope resolution (`resolve(string $setting, ...)`). |
| `Encryptor` | `Wtfzdotnet\Nucleus\Encryption` | Sodium AEAD encryption engine with AAD context binding. |
| `KeyProvider` | `Wtfzdotnet\Nucleus\Encryption` | Strategy for fetching current and historical decryption keys. |
| `TagAwareCacheInterface` | `Wtfzdotnet\Nucleus\Cache` | Extended PSR-16 cache interface supporting targeted tag invalidation. |
| `ValidatorInterface` | `Wtfzdotnet\Nucleus\Validation` | Contract for custom input validation rules. |
| `EventDispatcherInterface` | `Wtfzdotnet\Nucleus\Event` | PSR-14 compatible event dispatcher contract. |
| `AuditLoggerInterface` | `Wtfzdotnet\Nucleus\Audit` | Audit trail logging contract with sensitive value redaction. |

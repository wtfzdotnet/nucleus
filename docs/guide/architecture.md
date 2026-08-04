# Core Architecture

Nucleus strictly adheres to **Hexagonal Architecture (Ports and Adapters)**, separating the core domain model from persistence, caching, security, and event dispatching.

```mermaid
flowchart TD
    App[Application Code / Service] --> CS[ConfigurationService]
    CS --> Reg[SettingRegistry]
    CS --> Res[Resolver / LockedScopeResolver]
    
    subgraph Read Path
        Res --> EncProv[EncryptingProvider]
        EncProv --> CachProv[CachingProvider]
        CachProv --> BackProv[PdoProvider / ArrayProvider]
    画
    subgraph Write Path
        CS --> ValWrit[ValidatingWriter]
        ValWrit --> AudWrit[AuditingWriter]
        AudWrit --> EvtWrit[EventDispatchingWriter]
        EvtWrit --> EncWrit[EncryptingWriter]
        EncWrit --> CachWrit[CachingWriter]
        CachWrit --> BackWrit[PdoProvider / ArrayProvider]
    end
```

## Composition Pipeline

Advanced capabilities are attached using **Decorators** wrapped around the `Writer` and `Provider` ports. This keeps core interfaces unpolluted while allowing developers to stack features seamlessly:

```php
$writer = new ValidatingWriter(
    new AuditingWriter(
        new EventDispatchingWriter(
            new EncryptingWriter(
                new CachingWriter($pdoProvider, $cache),
                $registry,
                $encryptor
            ),
            $eventDispatcher
        ),
        $auditLogger,
        $registry
    ),
    $registry
);
```

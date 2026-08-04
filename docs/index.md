---
layout: home

hero:
  name: "Nucleus"
  text: "Multi-Tenant Configuration & Policy Engine for PHP"
  tagline: "Hexagonal architecture, Sodium AEAD encryption, PSR-16 tag-aware caching, PSR-14 events & PSR-3 auditing."
  actions:
    - theme: brand
      text: Get Started
      link: /guide/getting-started
    - theme: alt
      text: View API Reference
      link: /reference/api

features:
  - title: Multi-Tenant Scope Hierarchy
    details: Supports complex scope inheritance (Global -> Website -> Store -> User) with ancestor traversal and parent-enforced scope locking.
  - title: AEAD Field-Level Encryption
    details: Built-in libsodium XChaCha20-Poly1305 AEAD encryption with AAD context binding and seamless key rotation tooling.
  - title: PSR Standards Compliant
    details: Native alignment with PSR-16 (Cache), PSR-14 (Event Dispatcher), and PSR-3 (Logger) standards.
  - title: Composition Decorators
    details: Pure decorator composition pipeline — ValidatingWriter, AuditingWriter, EventDispatchingWriter, EncryptingWriter, CachingWriter.
---

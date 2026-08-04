# Encryption & Caching

Nucleus includes field-level AEAD encryption and PSR-16 tag-aware caching.

## Field-Level Sodium AEAD Encryption

Sensitive settings declared with `$definition->setSensitive(true)` are encrypted using **libsodium XChaCha20-Poly1305 AEAD**. 

### Additional Authenticated Data (AAD) Binding
Each ciphertext envelope (`ncenc1:...`) binds the Additional Authenticated Data to `{scope}:{setting_id}`. A ciphertext moved to a different scope or setting will fail decryption authentication:

```php
use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;

$key = new Key('key-1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
$keyProvider = new ArrayKeyProvider([$key], 'key-1');
$encryptor = new Encryptor($keyProvider);

// Envelopes embed key ID 'kid' for key rotation support
$envelope = $encryptor->encrypt('my-secret-password', 'default:db.password');
```

### Key Rotation Tooling (`Reencryptor`)
The `Reencryptor` operational tool re-encrypts legacy stored rows under old keys to the current active key in background batch jobs:

```php
use Wtfzdotnet\Nucleus\Encryption\Reencryptor;

$reencryptor = new Reencryptor($registry, $encryptor);
$count = $reencryptor->reencrypt($provider, $writer);
```

## Tag-Aware PSR-16 Caching

`CachingProvider` and `CachingWriter` wrap any PSR-16 `Psr\SimpleCache\CacheInterface`. When an `ArrayCache` or custom cache implementing `TagAwareCacheInterface` is passed, writes perform targeted tag invalidation (`scope:{scope}`, `setting:{setting}`) rather than clearing the full cache pool.

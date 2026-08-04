# Database & Persistence Adapters

Nucleus provides database storage adapters out of the box.

## Relational Database Storage (`PdoProvider`)

`PdoProvider` implements `Provider`, `Writer`, and `BatchWriter` using PDO. It works with SQLite, MySQL, PostgreSQL, or SQL Server.

### Table Schema Creation
Initialize the table schema (`scope`, `setting`, `value` composite key) with `createTableSchema()`:

```php
use Wtfzdotnet\Nucleus\Provider\PdoProvider;

$pdo = new PDO('sqlite:nucleus.db');
$provider = new PdoProvider($pdo, 'nucleus_settings');

// Auto-creates database table if not present
$provider->createTableSchema();
```

## Atomic Batch Writing (`BatchWriter`)

To save multiple settings in a single SQL transaction round-trip:

```php
$records = [
    ['scope' => 'default', 'setting' => 'currency', 'value' => 'USD'],
    ['scope' => 'default', 'setting' => 'timezone', 'value' => 'UTC'],
    ['scope' => 'website', 'setting' => 'currency', 'value' => 'EUR'],
];

$provider->saveMultiple($records);
```

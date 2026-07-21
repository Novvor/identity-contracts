# Novvor Identity Contracts

Stable, versioned DTOs, enums, claim names, error codes, and value objects shared
by Novvor Cloud Identity and its SDK consumers. This package contains no HTTP
client, persistence, signing, administrative operation, credential, or secret.

## Distribution

```bash
composer require novvor/identity-contracts
```

Public wire values follow semantic versioning. Removing or changing a published
value requires a new major version.

## Security

These types describe the public protocol surface; possession of this package
grants no access to Novvor Identity. Report vulnerabilities according to
[`SECURITY.md`](SECURITY.md).

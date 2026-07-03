# PHP Auth Permissions Exercise

## Context

This exercise uses an invented permission model for a multi-client API. It is not copied from any production project.

A user has a permission array like:

```php
[
    'superuser' => false,
    'client_ids' => [1001],
    'admin_client_ids' => [1002],
    'admanager_client_ids' => [1003],
    'locked_client_ids' => [],
    'locked_admin_client_ids' => [],
    'locked_admanager_client_ids' => [],
]
```

## Task

Implement the missing methods in `src/User.php`:

- `canAccessClient(int $clientId): bool`
- `canAdminClient(int $clientId): bool`
- `canManageAdsForClient(int $clientId): bool`

## Rules

- Superusers can access, administer, and manage ads for every client.
- Client admin access implies client read access.
- Client admin access implies ad-manager access.
- `client_ids` grants read access unless blocked by `locked_client_ids`.
- `admin_client_ids` grants admin access unless blocked by `locked_admin_client_ids`.
- `admanager_client_ids` grants ad-manager access unless blocked by `locked_admanager_client_ids`.
- `locked_admanager_client_ids` only blocks explicit ad-manager access. It must not block superuser or admin access.
- Lock lists are permission-specific. For example, `locked_admin_client_ids` blocks admin access, but it does not automatically block explicit read access from `client_ids`.
- Numeric string IDs in permission arrays should match integer client IDs.
- Missing or malformed permission arrays should deny access, not allow it.

## Discussion After Implementation

Be prepared to explain:

- Where this logic would be used in an API or middleware layer.
- Why permission code should usually deny by default.
- What additional API-level tests you would add for cross-client access.
- What you would log for denied access, and what you would avoid logging.

## Run Tests

```bash
composer install
vendor/bin/phpunit
```

The tests fail initially. Make them pass with a small, readable implementation.

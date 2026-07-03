<?php

declare(strict_types=1);

namespace Interview\AuthPermissions;

final readonly class User
{
    /**
     * @param array<string, mixed> $permissions
     */
    public function __construct(
        public int $id,
        public string $email,
        private array $permissions,
    ) {}

    public function isSuperuser(): bool
    {
        return ($this->permissions['superuser'] ?? false) === true;
    }

    public function canAccessClient(int $clientId): bool
    {
        // TODO: implement according to README.md and tests/UserTest.php.
        return false;
    }

    public function canAdminClient(int $clientId): bool
    {
        // TODO: implement according to README.md and tests/UserTest.php.
        return false;
    }

    public function canManageAdsForClient(int $clientId): bool
    {
        // TODO: implement according to README.md and tests/UserTest.php.
        return false;
    }

    private function hasClientPermission(string $key, int $clientId): bool
    {
        $clientIds = $this->permissions[$key] ?? [];

        if (! is_array($clientIds)) {
            return false;
        }

        foreach ($clientIds as $permittedClientId) {
            if ($permittedClientId === $clientId) {
                return true;
            }

            if (is_string($permittedClientId) && ctype_digit($permittedClientId) && (int) $permittedClientId === $clientId) {
                return true;
            }
        }

        return false;
    }
}

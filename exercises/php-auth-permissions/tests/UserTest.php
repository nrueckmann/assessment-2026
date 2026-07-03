<?php

declare(strict_types=1);

namespace Interview\AuthPermissions\Tests;

use Interview\AuthPermissions\User;
use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    public function test_superuser_can_access_everything(): void
    {
        $user = $this->user([
            'superuser' => true,
            'locked_client_ids' => [1001],
            'locked_admin_client_ids' => [1001],
            'locked_admanager_client_ids' => [1001],
        ]);

        self::assertTrue($user->canAccessClient(1001));
        self::assertTrue($user->canAdminClient(1001));
        self::assertTrue($user->canManageAdsForClient(1001));
    }

    public function test_read_access_uses_allow_list_and_lock_list(): void
    {
        $user = $this->user([
            'client_ids' => [1001, '1002'],
            'locked_client_ids' => ['1002'],
        ]);

        self::assertTrue($user->canAccessClient(1001));
        self::assertFalse($user->canAccessClient(1002));
        self::assertFalse($user->canAccessClient(1003));
    }

    public function test_admin_access_implies_read_access(): void
    {
        $user = $this->user([
            'admin_client_ids' => ['1001'],
        ]);

        self::assertTrue($user->canAdminClient(1001));
        self::assertTrue($user->canAccessClient(1001));
    }

    public function test_admin_access_uses_admin_lock_list(): void
    {
        $user = $this->user([
            'admin_client_ids' => [1001, 1002],
            'locked_admin_client_ids' => ['1002'],
        ]);

        self::assertTrue($user->canAdminClient(1001));
        self::assertFalse($user->canAdminClient(1002));
    }

    public function test_admin_lock_does_not_block_explicit_read_access(): void
    {
        $user = $this->user([
            'client_ids' => [1001],
            'admin_client_ids' => [1001],
            'locked_admin_client_ids' => [1001],
        ]);

        self::assertFalse($user->canAdminClient(1001));
        self::assertTrue($user->canAccessClient(1001));
    }

    public function test_ad_manager_access_uses_allow_list_and_lock_list(): void
    {
        $user = $this->user([
            'admanager_client_ids' => [1001, '1002'],
            'locked_admanager_client_ids' => [1002],
        ]);

        self::assertTrue($user->canManageAdsForClient(1001));
        self::assertFalse($user->canManageAdsForClient(1002));
        self::assertFalse($user->canManageAdsForClient(1003));
    }

    public function test_admin_access_implies_ad_manager_access_even_when_ad_manager_is_locked(): void
    {
        $user = $this->user([
            'admin_client_ids' => [1001],
            'locked_admanager_client_ids' => [1001],
        ]);

        self::assertTrue($user->canAdminClient(1001));
        self::assertTrue($user->canManageAdsForClient(1001));
    }

    public function test_ad_manager_lock_does_not_block_read_access(): void
    {
        $user = $this->user([
            'client_ids' => [1001],
            'admanager_client_ids' => [1001],
            'locked_admanager_client_ids' => [1001],
        ]);

        self::assertFalse($user->canManageAdsForClient(1001));
        self::assertTrue($user->canAccessClient(1001));
    }

    public function test_missing_or_malformed_permission_arrays_deny_access(): void
    {
        $user = $this->user([
            'client_ids' => '1001',
            'admin_client_ids' => null,
            'admanager_client_ids' => true,
        ]);

        self::assertFalse($user->canAccessClient(1001));
        self::assertFalse($user->canAdminClient(1001));
        self::assertFalse($user->canManageAdsForClient(1001));
    }

    /**
     * @param array<string, mixed> $permissions
     */
    private function user(array $permissions): User
    {
        return new User(1, 'candidate@example.test', $permissions);
    }
}

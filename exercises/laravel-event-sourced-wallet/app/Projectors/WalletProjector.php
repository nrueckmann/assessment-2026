<?php

declare(strict_types=1);

namespace Interview\LaravelEventSourcedWallet\Projectors;

use Interview\LaravelEventSourcedWallet\Models\StoredEvent;
use Interview\LaravelEventSourcedWallet\Models\Wallet;
use Interview\LaravelEventSourcedWallet\StorableEvents\MoneyDeposited;
use Interview\LaravelEventSourcedWallet\StorableEvents\MoneyWithdrawn;
use Interview\LaravelEventSourcedWallet\StorableEvents\WalletOpened;

final class WalletProjector
{
    public function apply(StoredEvent $event): void
    {
        switch ($event->event_type) {
            case WalletOpened::TYPE:
                $this->applyWalletOpened($event);
                break;
            case MoneyDeposited::TYPE:
                $this->applyMoneyDeposited($event);
                break;
            case MoneyWithdrawn::TYPE:
                $this->applyMoneyWithdrawn($event);
                break;
        }
    }

    private function applyWalletOpened(StoredEvent $event): void
    {
        Wallet::query()->firstOrCreate([
            'id' => $event->aggregate_uuid,
        ], [
            'balance' => 0,
        ]);
    }

    private function applyMoneyDeposited(StoredEvent $event): void
    {
        $amount = (int) ($event->payload['amount'] ?? 0);
        Wallet::query()->whereKey($event->aggregate_uuid)->increment('balance', $amount);
    }

    private function applyMoneyWithdrawn(StoredEvent $event): void
    {
        $amount = (int) ($event->payload['amount'] ?? 0);
        Wallet::query()->whereKey($event->aggregate_uuid)->decrement('balance', $amount);
    }
}

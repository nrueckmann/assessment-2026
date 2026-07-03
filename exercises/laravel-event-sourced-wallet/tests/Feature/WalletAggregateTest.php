<?php

declare(strict_types=1);

namespace Interview\LaravelEventSourcedWallet\Tests\Feature;

use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Interview\LaravelEventSourcedWallet\Aggregates\WalletAggregate;
use Interview\LaravelEventSourcedWallet\Models\StoredEvent;
use Interview\LaravelEventSourcedWallet\Models\Wallet;
use Interview\LaravelEventSourcedWallet\StorableEvents\MoneyDeposited;
use Interview\LaravelEventSourcedWallet\StorableEvents\MoneyWithdrawn;
use Interview\LaravelEventSourcedWallet\StorableEvents\WalletOpened;
use Interview\LaravelEventSourcedWallet\Tests\TestCase;

final class WalletAggregateTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_opens_a_wallet_by_recording_an_event_and_creating_a_projection(): void
    {
        $this->aggregate()->openWallet('wallet-1');

        $this->assertDatabaseHas('stored_events', [
            'aggregate_uuid' => 'wallet-1',
            'event_type' => WalletOpened::TYPE,
        ]);
        $this->assertDatabaseHas('wallets', [
            'id' => 'wallet-1',
            'balance' => 0,
        ]);
    }

    public function test_opening_an_existing_wallet_is_idempotent(): void
    {
        $this->aggregate()->openWallet('wallet-1');
        $this->aggregate()->openWallet('wallet-1');

        self::assertSame(1, StoredEvent::query()
            ->where('aggregate_uuid', 'wallet-1')
            ->where('event_type', WalletOpened::TYPE)
            ->count());
    }

    public function test_it_deposits_money_by_recording_an_event_and_updating_the_projection(): void
    {
        $aggregate = $this->aggregate();
        $aggregate->openWallet('wallet-1');
        $aggregate->deposit('wallet-1', 500, 'tx-1');

        $this->assertDatabaseHas('stored_events', [
            'aggregate_uuid' => 'wallet-1',
            'event_type' => MoneyDeposited::TYPE,
            'transaction_id' => 'tx-1',
        ]);
        self::assertSame(500, Wallet::query()->findOrFail('wallet-1')->balance);
    }

    public function test_duplicate_transaction_ids_are_idempotent(): void
    {
        $aggregate = $this->aggregate();
        $aggregate->openWallet('wallet-1');
        $aggregate->deposit('wallet-1', 500, 'tx-1');
        $aggregate->deposit('wallet-1', 500, 'tx-1');

        self::assertSame(500, Wallet::query()->findOrFail('wallet-1')->balance);
        self::assertSame(1, StoredEvent::query()
            ->where('event_type', MoneyDeposited::TYPE)
            ->where('transaction_id', 'tx-1')
            ->count());
    }

    public function test_it_withdraws_money_by_recording_an_event_and_updating_the_projection(): void
    {
        $aggregate = $this->aggregate();
        $aggregate->openWallet('wallet-1');
        $aggregate->deposit('wallet-1', 500, 'tx-1');
        $aggregate->withdraw('wallet-1', 200, 'tx-2');

        $this->assertDatabaseHas('stored_events', [
            'aggregate_uuid' => 'wallet-1',
            'event_type' => MoneyWithdrawn::TYPE,
            'transaction_id' => 'tx-2',
        ]);
        self::assertSame(300, Wallet::query()->findOrFail('wallet-1')->balance);
    }

    public function test_withdrawals_cannot_overdraw_and_do_not_record_events(): void
    {
        $aggregate = $this->aggregate();
        $aggregate->openWallet('wallet-1');
        $aggregate->deposit('wallet-1', 500, 'tx-1');

        try {
            $aggregate->withdraw('wallet-1', 700, 'tx-2');
            self::fail('Expected overdraft to throw a DomainException.');
        } catch (DomainException $exception) {
            self::assertSame('Insufficient funds.', $exception->getMessage());
        }

        self::assertSame(500, Wallet::query()->findOrFail('wallet-1')->balance);
        self::assertSame(0, StoredEvent::query()
            ->where('event_type', MoneyWithdrawn::TYPE)
            ->where('transaction_id', 'tx-2')
            ->count());
    }

    public function test_amounts_must_be_positive(): void
    {
        $aggregate = $this->aggregate();
        $aggregate->openWallet('wallet-1');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Amount must be positive.');

        $aggregate->deposit('wallet-1', 0, 'tx-1');
    }

    private function aggregate(): WalletAggregate
    {
        return $this->app->make(WalletAggregate::class);
    }
}

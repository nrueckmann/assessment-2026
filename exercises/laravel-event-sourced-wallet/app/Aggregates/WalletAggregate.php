<?php

declare(strict_types=1);

namespace Interview\LaravelEventSourcedWallet\Aggregates;

use Illuminate\Support\Facades\DB;
use Interview\LaravelEventSourcedWallet\Models\StoredEvent;
use Interview\LaravelEventSourcedWallet\Projectors\WalletProjector;

final readonly class WalletAggregate
{
    public function __construct(
        private WalletProjector $projector,
    ) {}

    public function openWallet(string $walletId): void
    {
        // TODO: record wallet_opened once and create the wallet projection.
    }

    public function deposit(string $walletId, int $amount, string $transactionId): void
    {
        // TODO: validate amount, record money_deposited, and update the projection.
    }

    public function withdraw(string $walletId, int $amount, string $transactionId): void
    {
        // TODO: validate amount, reject overdrafts, record money_withdrawn, and update the projection.
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function recordEvent(string $walletId, string $eventType, array $payload = [], ?string $transactionId = null): StoredEvent
    {
        return DB::transaction(function () use ($walletId, $eventType, $payload, $transactionId): StoredEvent {
            if ($transactionId !== null) {
                $existingEvent = StoredEvent::query()
                    ->where('transaction_id', $transactionId)
                    ->first();

                if ($existingEvent instanceof StoredEvent) {
                    return $existingEvent;
                }
            }

            $event = StoredEvent::query()->create([
                'aggregate_uuid' => $walletId,
                'event_type' => $eventType,
                'transaction_id' => $transactionId,
                'payload' => $payload,
            ]);

            $this->projector->apply($event);

            return $event;
        });
    }
}

# Laravel Event-Sourced Wallet Exercise

## Context

This is a small anonymized Laravel event-sourcing exercise. It uses real Laravel database transactions, Eloquent models, migrations, and feature tests through Orchestra Testbench. It is not copied from any production project.

The domain is a simple wallet ledger:

- Events are stored in `stored_events`.
- The `wallets` table is a projection/read model.
- The aggregate records events and applies them through a projector.

## Task

Implement the missing behavior in `app/Aggregates/WalletAggregate.php` so the feature tests pass.

## Requirements

- `openWallet($walletId)` records a `wallet_opened` event and creates a projection with balance `0`.
- Opening an already opened wallet should be idempotent and should not record a second open event.
- `deposit($walletId, $amount, $transactionId)` records `money_deposited` and increases the projected balance.
- `withdraw($walletId, $amount, $transactionId)` records `money_withdrawn` and decreases the projected balance.
- Amounts must be positive integers.
- Withdrawals must reject overdrafts with `DomainException('Insufficient funds.')`.
- Invalid commands must not record events.
- Reusing the same transaction ID should be idempotent and should not apply the event twice.
- Event persistence and projection update should happen in one database transaction.

## Run Tests

```bash
composer install
vendor/bin/phpunit
```

## Senior Discussion After Implementation

Be prepared to explain:

- What the source of truth is in this design.
- How projections could be rebuilt from stored events.
- What can go wrong if event persistence succeeds but projection update fails.
- How idempotency should work for external command retries.
- Which invariants belong in the aggregate versus the projector.

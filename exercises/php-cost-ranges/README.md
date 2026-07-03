# PHP Cost Ranges Exercise

## Context

This exercise models a simplified cost configuration for an invented logistics system. It is not copied from any production project.

Cost entries can be either fixed or weight-based:

```php
['type' => 'fixed', 'amount' => 500]

['type' => 'weight_based', 'amount' => 700, 'min_weight' => 0, 'max_weight' => 1000]
```

Amounts are integer minor units. Weights are integer grams.

## Task

Implement `CostRangeValidator::validate(array $costs): array`.

## Rules

- An empty list is valid.
- A fixed cost is valid by itself.
- Fixed and weight-based costs cannot be mixed.
- More than one fixed cost is invalid.
- Weight-based costs require `min_weight` and `max_weight`.
- `min_weight` must be less than or equal to `max_weight`.
- Weight ranges are inclusive and must not overlap.
- Gaps between ranges are allowed.
- Unknown fields are invalid.
- Invalid payloads should throw `DomainException` with useful messages.
- Valid weight-based costs should be returned sorted by `min_weight`.

## Discussion After Implementation

Be prepared to explain:

- Which checks belong in request validation and which belong in domain validation.
- How you would handle existing persisted data that violates the new rules.
- Why inclusive range boundaries make `0-100` and `100-200` overlap.
- Whether callers can rely on normalized output ordering.

## Run Tests

```bash
composer install
vendor/bin/phpunit
```

The tests fail initially. Make them pass with a small, readable implementation.

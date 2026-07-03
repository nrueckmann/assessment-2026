# PHP Error Classifier Exercise

## Context

This exercise models simplified classification of external API/import errors. It is not copied from any production project.

External systems return inconsistent errors. We classify them into stable CLI-style codes so schedulers and support tools can decide whether to retry, stop, or notify users.

## Task

Extend `src/ErrorClassifier.php` so all tests pass.

## Rules

- Existing behavior must keep working.
- Authentication/permission errors should map to `CODE_AUTH_FAILED`.
- Empty/no-data situations should map to `CODE_NO_DATA`.
- Rate-limit/quota errors should map to `CODE_QUOTA_LIMIT`.
- Temporary server/network errors should map to `CODE_BUSY`.
- Date-retention or lookback-window errors should map to `CODE_BOUNDARY_ERROR`.
- Unknown errors should map to `CODE_GENERIC_ERROR`.
- Avoid overly broad matches that would misclassify unrelated messages.

## Discussion After Implementation

Be prepared to explain:

- Which classified errors should be retried and which should stop immediately.
- Why pattern order matters.
- How broad string matches can create operational false positives.
- What sanitized information you would log for support and observability.

## Run Tests

```bash
composer install
vendor/bin/phpunit
```

The tests fail initially because boundary errors are not fully classified.

<?php

declare(strict_types=1);

namespace Interview\ErrorClassifier\Tests;

use Interview\ErrorClassifier\ErrorClassifier;
use PHPUnit\Framework\TestCase;

final class ErrorClassifierTest extends TestCase
{
    public function test_it_classifies_no_data_errors(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_NO_DATA,
            $this->classifier()->classify('Account has no data for the selected date range.'),
        );
    }

    public function test_it_classifies_authentication_errors(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_AUTH_FAILED,
            $this->classifier()->classify('Invalid API key was provided.'),
        );

        self::assertSame(
            ErrorClassifier::CODE_AUTH_FAILED,
            $this->classifier()->classify('Request failed.', 401),
        );
    }

    public function test_it_classifies_quota_errors(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_QUOTA_LIMIT,
            $this->classifier()->classify('External API returned throttle limit reached.'),
        );

        self::assertSame(
            ErrorClassifier::CODE_QUOTA_LIMIT,
            $this->classifier()->classify('Request failed.', 429),
        );
    }

    public function test_it_classifies_temporary_busy_errors(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_BUSY,
            $this->classifier()->classify('Gateway Timeout while fetching report.', 504),
        );

        self::assertSame(
            ErrorClassifier::CODE_BUSY,
            $this->classifier()->classify('Connection reset by peer.'),
        );
    }

    public function test_it_classifies_retention_boundary_errors(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_BOUNDARY_ERROR,
            $this->classifier()->classify('Start date must be equal to or after report type data retention start date.'),
        );
    }

    public function test_it_classifies_lookback_window_errors(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_BOUNDARY_ERROR,
            $this->classifier()->classify('Report date is outside the maximum lookback window.'),
        );
    }

    public function test_unknown_errors_are_generic(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_GENERIC_ERROR,
            $this->classifier()->classify('Unexpected vendor response.'),
        );
    }

    public function test_unrelated_window_messages_are_not_boundary_errors(): void
    {
        self::assertSame(
            ErrorClassifier::CODE_GENERIC_ERROR,
            $this->classifier()->classify('The browser window was closed before the preview loaded.'),
        );
    }

    private function classifier(): ErrorClassifier
    {
        return new ErrorClassifier();
    }
}

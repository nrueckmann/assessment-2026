<?php

declare(strict_types=1);

namespace Interview\ErrorClassifier;

final class ErrorClassifier
{
    public const CODE_GENERIC_ERROR = 100;
    public const CODE_NO_DATA = 101;
    public const CODE_AUTH_FAILED = 102;
    public const CODE_IMPORT_FAILED = 103;
    public const CODE_QUOTA_LIMIT = 104;
    public const CODE_BUSY = 105;
    public const CODE_USER_ERROR = 106;
    public const CODE_BOUNDARY_ERROR = 107;

    /**
     * @var list<array{messages: list<string>, codes: list<int>, result: int}>
     */
    private const PATTERNS = [
        [
            'messages' => [
                'no data available',
                'there is no advertising data',
                'account has no data',
            ],
            'codes' => [],
            'result' => self::CODE_NO_DATA,
        ],
        [
            'messages' => [
                'invalid authentication credentials',
                'invalid api key',
                'token has expired',
                'access token',
                'permission denied',
                'unauthorized',
            ],
            'codes' => [401, 403],
            'result' => self::CODE_AUTH_FAILED,
        ],
        [
            'messages' => [
                'quota',
                'rate limit',
                'too many requests',
                'throttle limit',
            ],
            'codes' => [429, self::CODE_QUOTA_LIMIT],
            'result' => self::CODE_QUOTA_LIMIT,
        ],
        [
            'messages' => [
                'please retry your request later',
                'could not resolve host',
                'could not connect to host',
                'connection reset by peer',
                'service temporarily unavailable',
                'internal server error',
                'gateway timeout',
            ],
            'codes' => [500, 502, 503, 504, self::CODE_BUSY],
            'result' => self::CODE_BUSY,
        ],
        // TODO: add boundary/lookback/retention classifications without broad false positives.
    ];

    public function classify(string $message, int $code = 0): int
    {
        $normalizedMessage = strtolower($message);

        foreach (self::PATTERNS as $pattern) {
            if (in_array($code, $pattern['codes'], true)) {
                return $pattern['result'];
            }

            foreach ($pattern['messages'] as $needle) {
                if (str_contains($normalizedMessage, $needle)) {
                    return $pattern['result'];
                }
            }
        }

        return self::CODE_GENERIC_ERROR;
    }
}

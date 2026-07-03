<?php

declare(strict_types=1);

namespace Interview\LaravelEventSourcedWallet\StorableEvents;

final class MoneyWithdrawn
{
    public const TYPE = 'money_withdrawn';
}

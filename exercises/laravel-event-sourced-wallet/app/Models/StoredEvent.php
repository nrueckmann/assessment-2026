<?php

declare(strict_types=1);

namespace Interview\LaravelEventSourcedWallet\Models;

use Illuminate\Database\Eloquent\Model;

final class StoredEvent extends Model
{
    protected $fillable = [
        'aggregate_uuid',
        'event_type',
        'transaction_id',
        'payload',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}

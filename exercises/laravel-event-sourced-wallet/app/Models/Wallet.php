<?php

declare(strict_types=1);

namespace Interview\LaravelEventSourcedWallet\Models;

use Illuminate\Database\Eloquent\Model;

final class Wallet extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'balance',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'balance' => 'integer',
        ];
    }
}

<?php

declare(strict_types=1);

namespace Interview\LaravelClientNotes\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ClientNote extends Model
{
    protected $fillable = [
        'client_id',
        'title',
        'body',
        'due_date',
        'is_resolved',
    ];

    /**
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'date:Y-m-d',
            'is_resolved' => 'boolean',
        ];
    }
}

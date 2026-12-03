<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Named SchoolEvent to avoid a clash with Laravel's Event facade; the table is "events".
 */
class SchoolEvent extends Model
{
    protected $table = 'events';

    /** @var list<string> */
    protected $fillable = [
        'title',
        'location',
        'category',
        'starts_at',
        'ends_at',
        'created_by',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

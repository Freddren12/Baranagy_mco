<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResidentRequest extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'reference',
        'user_id',
        'type',
        'purpose',
        'copies',
        'pickup_date',
        'status',
        'remarks',
        'archived_at',
        'resident_archived_at',
        'resident_archive_seen_at',
        'attachment_path',
        'attachment_original_name',
        'status_changed_by',
        'status_changed_at',
        'received_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'pickup_date' => 'date',
            'status_changed_at' => 'datetime',
            'received_confirmed_at' => 'datetime',
            'archived_at' => 'datetime',
            'resident_archived_at' => 'datetime',
            'resident_archive_seen_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusChangedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_changed_by');
    }
}

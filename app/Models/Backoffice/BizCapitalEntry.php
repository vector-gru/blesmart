<?php

namespace App\Models\Backoffice;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BizCapitalEntry extends Model
{
    protected $table = 'biz_capital_entries';

    protected $fillable = [
        'contributor_name',
        'user_id',
        'amount',
        'contributed_at',
        'purpose',
        'notes',
        'logged_by',
    ];

    protected function casts(): array
    {
        return [
            'amount'         => 'decimal:2',
            'contributed_at' => 'date',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    /**
     * The system user who is the contributor (nullable — may be an external investor).
     */
    public function contributor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}

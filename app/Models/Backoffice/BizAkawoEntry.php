<?php

namespace App\Models\Backoffice;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BizAkawoEntry extends Model
{
    protected $table = 'biz_akawo_entries';

    protected $fillable = [
        'biz_akawo_institution_id',
        'amount',
        'entry_date',
        'logged_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount'     => 'decimal:2',
            'entry_date' => 'date',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function institution(): BelongsTo
    {
        return $this->belongsTo(BizAkawoInstitution::class, 'biz_akawo_institution_id');
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}

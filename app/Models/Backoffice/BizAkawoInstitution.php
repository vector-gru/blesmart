<?php

namespace App\Models\Backoffice;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BizAkawoInstitution extends Model
{
    protected $table = 'biz_akawo_institutions';

    protected $fillable = [
        'name',
        'agent_name',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function entries(): HasMany
    {
        return $this->hasMany(BizAkawoEntry::class, 'biz_akawo_institution_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Running total deposited with this institution (all time).
     */
    public function getRunningTotalAttribute(): float
    {
        return (float) $this->entries()->sum('amount');
    }
}

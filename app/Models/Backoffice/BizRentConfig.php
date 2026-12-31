<?php

namespace App\Models\Backoffice;

use Illuminate\Database\Eloquent\Model;

class BizRentConfig extends Model
{
    protected $table = 'biz_rent_config';

    protected $fillable = [
        'monthly_amount',
        'start_date',
        'total_months',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'monthly_amount' => 'decimal:2',
            'start_date'     => 'date',
            'total_months'   => 'integer',
        ];
    }

    // ── Singleton accessor ───────────────────────────────────────────────────

    /**
     * Returns the single rent configuration row, or null if not yet set up.
     */
    public static function current(): ?static
    {
        return static::first();
    }
}

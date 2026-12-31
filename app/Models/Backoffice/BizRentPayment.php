<?php

namespace App\Models\Backoffice;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BizRentPayment extends Model
{
    protected $table = 'biz_rent_payments';

    protected $fillable = [
        'year',
        'month',
        'amount_paid',
        'paid_at',
        'notes',
        'logged_by',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid' => 'decimal:2',
            'paid_at'     => 'date',
            'year'        => 'integer',
            'month'       => 'integer',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Returns the payment for a specific year/month, or null.
     */
    public static function forMonth(int $year, int $month): ?static
    {
        return static::where('year', $year)->where('month', $month)->first();
    }

    /**
     * Full month name + year — e.g. "January 2025".
     */
    public function getMonthLabelAttribute(): string
    {
        return \Carbon\Carbon::createFromDate($this->year, $this->month, 1)->format('F Y');
    }
}

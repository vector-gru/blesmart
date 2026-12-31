<?php

namespace App\Models\Backoffice;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BizExpense extends Model
{
    protected $table = 'biz_expenses';

    protected $fillable = [
        'biz_expense_category_id',
        'description',
        'amount',
        'expense_date',
        'logged_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'decimal:2',
            'expense_date' => 'date',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(BizExpenseCategory::class, 'biz_expense_category_id');
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}

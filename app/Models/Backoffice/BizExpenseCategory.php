<?php

namespace App\Models\Backoffice;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BizExpenseCategory extends Model
{
    protected $table = 'biz_expense_categories';

    protected $fillable = ['name', 'color'];

    // ── Relationships ────────────────────────────────────────────────────────

    public function expenses(): HasMany
    {
        return $this->hasMany(BizExpense::class, 'biz_expense_category_id');
    }
}

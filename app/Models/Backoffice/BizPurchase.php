<?php

namespace App\Models\Backoffice;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BizPurchase extends Model
{
    protected $table = 'biz_purchases';

    protected $fillable = [
        'biz_product_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'supplier',
        'notes',
        'purchased_at',
        'logged_by',
    ];

    protected function casts(): array
    {
        return [
            'unit_cost'    => 'decimal:2',
            'total_cost'   => 'decimal:2',
            'quantity'     => 'integer',
            'purchased_at' => 'date',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function product(): BelongsTo
    {
        return $this->belongsTo(BizProduct::class, 'biz_product_id');
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}

<?php

namespace App\Models\Backoffice;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BizSaleItem extends Model
{
    protected $table = 'biz_sale_items';

    protected $fillable = [
        'biz_sale_id',
        'biz_product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'unit_price'  => 'decimal:2',
            'total_price' => 'decimal:2',
            'quantity'    => 'integer',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function sale(): BelongsTo
    {
        return $this->belongsTo(BizSale::class, 'biz_sale_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(BizProduct::class, 'biz_product_id');
    }
}

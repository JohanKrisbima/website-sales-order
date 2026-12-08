<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesOrderItem extends Model
{
    protected $fillable = [
        'sales_order_id',
        'product_id',
        'qty',
        'unit_price',
        'subtotal_dpp',
        'carton_qty',
        'subtotal_weight_kg',
        'subtotal_volume_m3',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'unit_price' => 'float',
            'subtotal_dpp' => 'float',
            'carton_qty' => 'float',
            'subtotal_weight_kg' => 'float',
            'subtotal_volume_m3' => 'float',
        ];
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesOrderExpedition extends Model
{
    protected $fillable = [
        'sales_order_id',
        'expedition_id',
        'calculated_kg_cost',
        'calculated_m3_cost',
        'selected_cost',
        'charge_basis',
    ];

    protected function casts(): array
    {
        return [
            'calculated_kg_cost' => 'float',
            'calculated_m3_cost' => 'float',
            'selected_cost' => 'float',
        ];
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function expedition(): BelongsTo
    {
        return $this->belongsTo(Expedition::class);
    }
}

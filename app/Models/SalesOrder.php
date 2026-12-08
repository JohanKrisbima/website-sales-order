<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrder extends Model
{
    protected $fillable = [
        'order_number',
        'order_date',
        'customer_id',
        'total_dpp',
        'total_weight_kg',
        'total_volume_m3',
        'total_expedition_cost',
        'cost_ratio',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'total_dpp' => 'float',
            'total_weight_kg' => 'float',
            'total_volume_m3' => 'float',
            'total_expedition_cost' => 'float',
            'cost_ratio' => 'float',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function expeditions(): HasMany
    {
        return $this->hasMany(SalesOrderExpedition::class);
    }
}

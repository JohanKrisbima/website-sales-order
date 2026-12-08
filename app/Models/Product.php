<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'code',
        'description',
        'unit',
        'cubic_unit',
        'weight_kg_per_carton',
        'volume_m3_per_carton',
        'conversion',
        'unit_price',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg_per_carton' => 'float',
            'volume_m3_per_carton' => 'float',
            'conversion' => 'integer',
            'unit_price' => 'float',
        ];
    }

    public function salesOrderItems(): HasMany
    {
        return $this->hasMany(SalesOrderItem::class);
    }
}

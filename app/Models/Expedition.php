<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expedition extends Model
{
    protected $fillable = [
        'name',
        'rate_per_kg',
        'rate_per_m3',
    ];

    protected function casts(): array
    {
        return [
            'rate_per_kg' => 'float',
            'rate_per_m3' => 'float',
        ];
    }

    public function salesOrderExpeditions(): HasMany
    {
        return $this->hasMany(SalesOrderExpedition::class);
    }
}

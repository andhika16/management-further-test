<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'yield_meat_target',
        'total_meat_target',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'yield_meat_target' => 'decimal:2',
            'total_meat_target' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get production reports for this product.
     */
    public function productionReports(): HasMany
    {
        return $this->hasMany(ProductionReport::class, 'product_id');
    }

    /**
     * Scope for active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

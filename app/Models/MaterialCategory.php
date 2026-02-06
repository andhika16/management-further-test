<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'sort_order',
        'fields_config',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fields_config' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get materials in this category.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'category_id');
    }

    /**
     * Scope for active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}

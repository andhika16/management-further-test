<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get production reports for this line.
     */
    public function productionReports(): HasMany
    {
        return $this->hasMany(ProductionReport::class, 'line_id');
    }

    /**
     * Scope for active lines.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

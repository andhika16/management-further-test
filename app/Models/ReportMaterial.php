<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'material_id',
        'category_code',
        'material_code',
        'material_name',
        'quantity',
        'unit',
        'waktu_mulai',
        'waktu_selesai',
        'waktu_kirim',
        'waktu_terima',
        'paringas',
        'checker',
        'additional_data',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'additional_data' => 'array',
        ];
    }

    /**
     * Get the production report.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(ProductionReport::class, 'report_id');
    }

    /**
     * Get the material.
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * Scope to filter by category.
     */
    public function scopeInCategory($query, string $categoryCode)
    {
        return $query->where('category_code', $categoryCode);
    }
}

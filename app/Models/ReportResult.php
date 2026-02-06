<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'result_type',
        'result_name',
        'value',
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
            'value' => 'decimal:2',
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
     * Scope to filter by result type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('result_type', $type);
    }
}

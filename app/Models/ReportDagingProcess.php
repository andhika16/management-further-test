<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportDagingProcess extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        // Chillroom
        'chillroom',
        'tgl_daging_masuk',
        'tgl_daging_keluar',
        // Laska Autogrind
        'laska_ukuran_hole_plate',
        'laska_jumlah_digiling',
        // Bowl Cutter
        'bowl_cutter_minyak',
        'bowl_cutter_es',
        'bowl_cutter_preforn',
        'bowl_cutter_daging_digiling',
        // Time tracking
        'waktu_mulai',
        'waktu_selesai',
        // Additional
        'additional_data',
    ];

    protected function casts(): array
    {
        return [
            'tgl_daging_masuk' => 'datetime',
            'tgl_daging_keluar' => 'datetime',
            'laska_jumlah_digiling' => 'decimal:2',
            'bowl_cutter_minyak' => 'decimal:2',
            'bowl_cutter_es' => 'decimal:2',
            'bowl_cutter_daging_digiling' => 'decimal:2',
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
     * Calculate total time in chillroom (in hours).
     */
    public function getChillroomDurationAttribute(): ?float
    {
        if ($this->tgl_daging_masuk && $this->tgl_daging_keluar) {
            return $this->tgl_daging_masuk->diffInHours($this->tgl_daging_keluar);
        }
        return null;
    }
}

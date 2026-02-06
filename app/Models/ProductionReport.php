<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductionReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'line_id',
        'created_by',
        'approved_by',
        'production_date',
        'batch_number',
        'shift',
        'yield_meat',
        'total_meat',
        'reject_percentage',
        'status',
        'approved_at',
        'notes',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'yield_meat' => 'decimal:2',
            'total_meat' => 'decimal:2',
            'reject_percentage' => 'decimal:2',
            'status' => ReportStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    // ============================================
    // Relationships
    // ============================================

    /**
     * Get the product for this report.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the production line for this report.
     */
    public function line(): BelongsTo
    {
        return $this->belongsTo(ProductionLine::class, 'line_id');
    }

    /**
     * Get the user who created this report.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who approved this report.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get materials for this report.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(ReportMaterial::class, 'report_id');
    }

    /**
     * Get daging processes for this report.
     */
    public function dagingProcesses(): HasMany
    {
        return $this->hasMany(ReportDagingProcess::class, 'report_id');
    }

    /**
     * Get the single daging process (usually one per report).
     */
    public function dagingProcess(): HasOne
    {
        return $this->hasOne(ReportDagingProcess::class, 'report_id');
    }

    /**
     * Get results for this report.
     */
    public function results(): HasMany
    {
        return $this->hasMany(ReportResult::class, 'report_id');
    }

    // ============================================
    // Scopes
    // ============================================

    /**
     * Scope for draft reports.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', ReportStatus::DRAFT);
    }

    /**
     * Scope for submitted reports.
     */
    public function scopeSubmitted($query)
    {
        return $query->where('status', ReportStatus::SUBMITTED);
    }

    /**
     * Scope for approved reports.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', ReportStatus::APPROVED);
    }

    /**
     * Scope for reports by date range.
     */
    public function scopeDateRange($query, $start, $end)
    {
        return $query->whereBetween('production_date', [$start, $end]);
    }

    // ============================================
    // Helper Methods
    // ============================================

    /**
     * Check if report can be edited.
     */
    public function canEdit(): bool
    {
        return in_array($this->status, [ReportStatus::DRAFT, ReportStatus::REJECTED]);
    }

    /**
     * Check if report can be approved.
     */
    public function canApprove(): bool
    {
        return $this->status === ReportStatus::SUBMITTED;
    }

    /**
     * Submit the report for approval.
     */
    public function submit(): void
    {
        $this->update(['status' => ReportStatus::SUBMITTED]);
    }

    /**
     * Approve the report.
     */
    public function approve(User $approver): void
    {
        $this->update([
            'status' => ReportStatus::APPROVED,
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);
    }

    /**
     * Reject the report.
     */
    public function reject(User $approver, string $reason): void
    {
        $this->update([
            'status' => ReportStatus::REJECTED,
            'approved_by' => $approver->id,
            'rejection_reason' => $reason,
        ]);
    }
}

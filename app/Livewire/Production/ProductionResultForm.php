<?php

namespace App\Livewire\Production;

use App\Models\ProductionReport;
use App\Models\ReportResult;
use Livewire\Component;

class ProductionResultForm extends Component
{
    public ?ProductionReport $report = null;
    public int $reportId;

    // Produk Section
    public array $produk = [
        'mulai' => ['weight' => '', 'time' => ''],
        'akhir' => ['weight' => '', 'time' => ''],
        'total' => ['weight' => '', 'time' => ''] // Total might be calculated or manual
    ];

    // Batter Section
    public array $batter = [
        'mulai' => ['weight' => '', 'time' => ''],
        'akhir' => ['weight' => '', 'time' => ''],
        'total' => ['weight' => '', 'time' => '']
    ];

    // UI helper for accordion/tabs if needed, simplified for now
    
    public function mount(int $reportId): void
    {
        $this->reportId = $reportId;
        $this->report = ProductionReport::find($reportId);
        
        $this->loadExistingData();
    }

    protected function loadExistingData(): void
    {
        if (!$this->report) return;

        // Load Produk Results
        $this->loadSectionIfExists('produk', $this->produk);
        
        // Load Batter Results
        $this->loadSectionIfExists('batter', $this->batter);
    }

    protected function loadSectionIfExists(string $type, array &$targetArray): void
    {
        $results = $this->report->results()->ofType($type)->get();

        foreach ($results as $result) {
            $key = $result->result_name; // 'mulai', 'akhir', 'total'
            if (isset($targetArray[$key])) {
                $targetArray[$key]['weight'] = $result->value;
                $targetArray[$key]['time'] = $result->waktu_mulai ? \Carbon\Carbon::parse($result->waktu_mulai)->format('H:i') : '';
            }
        }
    }

    public function saveResults(): void
    {
        $this->validate([
            'produk.*.weight' => 'nullable|numeric|min:0',
            'batter.*.weight' => 'nullable|numeric|min:0',
        ]);

        // Save Produk
        $this->saveSection('produk', $this->produk);

        // Save Batter
        $this->saveSection('batter', $this->batter);

        $this->dispatch('notify', message: 'Data Hasil Produksi berhasil disimpan', type: 'success');
    }

    protected function saveSection(string $type, array $data): void
    {
        foreach ($data as $name => $values) {
            // Skip if empty
            if ($values['weight'] === '' && $values['time'] === '') {
                continue;
            }

            ReportResult::updateOrCreate(
                [
                    'report_id' => $this->reportId,
                    'result_type' => $type,
                    'result_name' => $name,
                ],
                [
                    'value' => $values['weight'] === '' ? null : $values['weight'],
                    'unit' => 'kg',
                    'waktu_mulai' => $values['time'] === '' ? null : $values['time'],
                    // additional fields provided by defaults or nulls
                ]
            );
        }
    }

    // Auto-calculate totals ??
    // For now simple manual input as per likely requirement unless specified
    public function updatedProduk($value, $key)
    {
        // Example: if start and end are filled, verify something?
        // Or calculate total used if "mulai" is initial stock and "akhir" is remaining?
        // Usually: Total = Mulai - Akhir (Usage) OR Total = Mulai + Akhir (Tracking)
        // Without specific formula, I'll leave as manual input or simple "Total" field.
    }

    public function render()
    {
        return view('livewire.production.production-result-form');
    }
}

<?php

namespace App\Livewire\Production;

use App\Models\ProductionReport;
use App\Models\ReportDagingProcess;
use Livewire\Component;

class DagingProcessForm extends Component
{
    public ?ProductionReport $report = null;
    public int $reportId;

    // Chillroom fields
    public ?string $chillroom = '';
    public ?string $tgl_daging_masuk = '';
    public ?string $tgl_daging_keluar = '';

    // Laska Autogrind fields
    public ?string $laska_ukuran_hole_plate = '';
    public $laska_jumlah_digiling = '';

    // Bowl Cutter fields
    public $bowl_cutter_minyak = '';
    public $bowl_cutter_es = '';
    public $bowl_cutter_preforn = '';
    public $bowl_cutter_daging_digiling = '';

    // Time tracking
    public ?string $waktu_mulai = '';
    public ?string $waktu_selesai = '';

    // Additional data (JSON)
    public array $additional_data = [];

    // UI State
    public bool $isLoaded = false;
    public ?int $processId = null;

    public function mount(int $reportId): void
    {
        $this->reportId = $reportId;
        $this->report = ProductionReport::find($reportId);

        // Load existing data if available
        $this->loadExistingData();
    }

    protected function loadExistingData(): void
    {
        if (!$this->report) return;

        $dagingProcess = $this->report->dagingProcesses()->first();

        if ($dagingProcess) {
            $this->processId = $dagingProcess->id;
            
            // Chillroom
            $this->chillroom = $dagingProcess->chillroom ?? '';
            $this->tgl_daging_masuk = $dagingProcess->tgl_daging_masuk?->format('Y-m-d\TH:i') ?? '';
            $this->tgl_daging_keluar = $dagingProcess->tgl_daging_keluar?->format('Y-m-d\TH:i') ?? '';

            // Laska
            $this->laska_ukuran_hole_plate = $dagingProcess->laska_ukuran_hole_plate ?? '';
            $this->laska_jumlah_digiling = $dagingProcess->laska_jumlah_digiling ?? '';

            // Bowl Cutter
            $this->bowl_cutter_minyak = $dagingProcess->bowl_cutter_minyak ?? '';
            $this->bowl_cutter_es = $dagingProcess->bowl_cutter_es ?? '';
            $this->bowl_cutter_preforn = $dagingProcess->bowl_cutter_preforn ?? '';
            $this->bowl_cutter_daging_digiling = $dagingProcess->bowl_cutter_daging_digiling ?? '';

            // Time
            $this->waktu_mulai = $dagingProcess->waktu_mulai ?? '';
            $this->waktu_selesai = $dagingProcess->waktu_selesai ?? '';

            // Additional
            $this->additional_data = $dagingProcess->additional_data ?? [];
        }

        $this->isLoaded = true;
    }

    public function saveDagingProcess(): void
    {
        $this->validate([
            'chillroom' => 'nullable|string|max:255',
            'tgl_daging_masuk' => 'nullable|date',
            'tgl_daging_keluar' => 'nullable|date|after_or_equal:tgl_daging_masuk',
            'laska_ukuran_hole_plate' => 'nullable|string|max:50',
            'laska_jumlah_digiling' => 'nullable|numeric|min:0',
            'bowl_cutter_minyak' => 'nullable|numeric|min:0',
            'bowl_cutter_es' => 'nullable|numeric|min:0',
            'bowl_cutter_preforn' => 'nullable|numeric|min:0',
            'bowl_cutter_daging_digiling' => 'nullable|numeric|min:0',
        ]);

        $data = [
            'report_id' => $this->reportId,
            'chillroom' => $this->chillroom ?: null,
            'tgl_daging_masuk' => $this->tgl_daging_masuk ?: null,
            'tgl_daging_keluar' => $this->tgl_daging_keluar ?: null,
            'laska_ukuran_hole_plate' => $this->laska_ukuran_hole_plate ?: null,
            'laska_jumlah_digiling' => $this->laska_jumlah_digiling ?: null,
            'bowl_cutter_minyak' => $this->bowl_cutter_minyak ?: null,
            'bowl_cutter_es' => $this->bowl_cutter_es ?: null,
            'bowl_cutter_preforn' => $this->bowl_cutter_preforn ?: null,
            'bowl_cutter_daging_digiling' => $this->bowl_cutter_daging_digiling ?: null,
            'waktu_mulai' => $this->waktu_mulai ?: null,
            'waktu_selesai' => $this->waktu_selesai ?: null,
            'additional_data' => $this->additional_data,
        ];

        if ($this->processId) {
            ReportDagingProcess::where('id', $this->processId)->update($data);
        } else {
            $process = ReportDagingProcess::create($data);
            $this->processId = $process->id;
        }

        $this->dispatch('notify', message: 'Data Proses Daging berhasil disimpan', type: 'success');
    }

    public function getChillroomDurationProperty(): ?string
    {
        if ($this->tgl_daging_masuk && $this->tgl_daging_keluar) {
            try {
                $masuk = \Carbon\Carbon::parse($this->tgl_daging_masuk);
                $keluar = \Carbon\Carbon::parse($this->tgl_daging_keluar);
                $hours = $masuk->diffInHours($keluar);
                $minutes = $masuk->diffInMinutes($keluar) % 60;
                return "{$hours} jam {$minutes} menit";
            } catch (\Exception $e) {
                return null;
            }
        }
        return null;
    }

    public function render()
    {
        return view('livewire.production.daging-process-form');
    }
}

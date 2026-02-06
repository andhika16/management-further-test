<?php

namespace App\Livewire\Production;

use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\ProductionReport;
use App\Models\ReportMaterial;
use Livewire\Component;
use Livewire\Attributes\On;

class MaterialInputForm extends Component
{
    public ?ProductionReport $report = null;
    public int $reportId;
    
    // Material rows grouped by category
    public array $materials = [];
    
    // Category list for tabs
    public array $categories = [];
    
    // Active tab
    public string $activeCategory = '';

    public function mount(int $reportId): void
    {
        $this->reportId = $reportId;
        $this->report = ProductionReport::find($reportId);
        
        // Load categories
        $this->categories = MaterialCategory::active()
            ->ordered()
            ->get()
            ->map(fn($cat) => [
                'id' => $cat->id,
                'code' => $cat->code,
                'name' => $cat->name,
            ])
            ->toArray();
        
        // Set default active category
        if (!empty($this->categories)) {
            $this->activeCategory = $this->categories[0]['code'];
        }
        
        // Initialize materials array for each category
        foreach ($this->categories as $category) {
            $this->materials[$category['code']] = [];
        }
        
        // Load existing materials if editing
        $this->loadExistingMaterials();
    }

    protected function loadExistingMaterials(): void
    {
        if (!$this->report) return;

        $existingMaterials = $this->report->materials()->get();

        foreach ($existingMaterials as $material) {
            $categoryCode = $material->category_code;
            if (isset($this->materials[$categoryCode])) {
                $this->materials[$categoryCode][] = [
                    'id' => $material->id,
                    'material_id' => $material->material_id,
                    'material_code' => $material->material_code,
                    'material_name' => $material->material_name,
                    'quantity' => $material->quantity,
                    'unit' => $material->unit,
                    'waktu_mulai' => $material->waktu_mulai,
                    'waktu_selesai' => $material->waktu_selesai,
                    'waktu_kirim' => $material->waktu_kirim,
                    'waktu_terima' => $material->waktu_terima,
                    'paringas' => $material->paringas,
                    'checker' => $material->checker,
                ];
            }
        }
    }

    public function setActiveCategory(string $code): void
    {
        $this->activeCategory = $code;
    }

    public function addMaterialRow(string $categoryCode): void
    {
        $this->materials[$categoryCode][] = [
            'id' => null,
            'material_id' => null,
            'material_code' => '',
            'material_name' => '',
            'quantity' => '',
            'unit' => '',
            'waktu_mulai' => '',
            'waktu_selesai' => '',
            'waktu_kirim' => '',
            'waktu_terima' => '',
            'paringas' => '',
            'checker' => '',
        ];
    }

    public function removeMaterialRow(string $categoryCode, int $index): void
    {
        $row = $this->materials[$categoryCode][$index] ?? null;
        
        // If this row has an ID, delete from database
        if ($row && $row['id']) {
            ReportMaterial::destroy($row['id']);
        }
        
        // Remove from array
        unset($this->materials[$categoryCode][$index]);
        $this->materials[$categoryCode] = array_values($this->materials[$categoryCode]);
    }

    public function updateMaterialFromSelect(string $categoryCode, int $index, $materialId): void
    {
        if ($materialId) {
            $material = Material::find($materialId);
            if ($material) {
                $this->materials[$categoryCode][$index]['material_id'] = $material->id;
                $this->materials[$categoryCode][$index]['material_code'] = $material->code;
                $this->materials[$categoryCode][$index]['material_name'] = $material->name;
                $this->materials[$categoryCode][$index]['unit'] = $material->unit ?? '';
            }
        }
    }

    public function saveMaterials(): void
    {
        if (!$this->report) {
            $this->dispatch('notify', message: 'Report tidak ditemukan', type: 'error');
            return;
        }

        foreach ($this->materials as $categoryCode => $rows) {
            foreach ($rows as $row) {
                // Skip empty rows
                if (empty($row['material_name']) && empty($row['quantity'])) {
                    continue;
                }

                $data = [
                    'report_id' => $this->reportId,
                    'category_code' => $categoryCode,
                    'material_id' => $row['material_id'] ?: null,
                    'material_code' => $row['material_code'],
                    'material_name' => $row['material_name'],
                    'quantity' => $row['quantity'] ?: null,
                    'unit' => $row['unit'],
                    'waktu_mulai' => $row['waktu_mulai'] ?: null,
                    'waktu_selesai' => $row['waktu_selesai'] ?: null,
                    'waktu_kirim' => $row['waktu_kirim'] ?: null,
                    'waktu_terima' => $row['waktu_terima'] ?: null,
                    'paringas' => $row['paringas'],
                    'checker' => $row['checker'],
                ];

                if ($row['id']) {
                    // Update existing
                    ReportMaterial::where('id', $row['id'])->update($data);
                } else {
                    // Create new
                    ReportMaterial::create($data);
                }
            }
        }

        // Reload to get new IDs
        $this->loadExistingMaterials();
        
        $this->dispatch('notify', message: 'Material berhasil disimpan', type: 'success');
    }

    public function getMaterialsForCategory(string $categoryCode): array
    {
        $category = MaterialCategory::where('code', $categoryCode)->first();
        
        if (!$category) {
            return [];
        }

        return Material::where('category_id', $category->id)
            ->active()
            ->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'code' => $m->code,
                'name' => $m->name,
                'label' => "{$m->code} - {$m->name}",
            ])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.production.material-input-form', [
            'availableMaterials' => $this->getMaterialsForCategory($this->activeCategory),
        ]);
    }
}

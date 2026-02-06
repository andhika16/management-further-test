<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\MaterialCategory;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = [
            'DAGING' => [
                ['code' => 'DG001', 'name' => 'Daging Ayam Paha', 'unit' => 'kg'],
                ['code' => 'DG002', 'name' => 'Daging Ayam Dada', 'unit' => 'kg'],
                ['code' => 'DG003', 'name' => 'Daging Ayam MDM', 'unit' => 'kg'],
                ['code' => 'DG004', 'name' => 'Kulit Ayam', 'unit' => 'kg'],
            ],
            'SEASONING' => [
                ['code' => 'SS001', 'name' => 'Garam Halus', 'unit' => 'kg'],
                ['code' => 'SS002', 'name' => 'MSG', 'unit' => 'kg'],
                ['code' => 'SS003', 'name' => 'Lada Bubuk', 'unit' => 'kg'],
                ['code' => 'SS004', 'name' => 'Bawang Putih Bubuk', 'unit' => 'kg'],
            ],
            'PREMIX' => [
                ['code' => 'PM001', 'name' => 'Premix Nugget A', 'unit' => 'kg'],
                ['code' => 'PM002', 'name' => 'Premix Nugget B', 'unit' => 'kg'],
                ['code' => 'PM003', 'name' => 'Premix Special', 'unit' => 'kg'],
            ],
            'AIR' => [
                ['code' => 'AR001', 'name' => 'Air RO', 'unit' => 'L'],
                ['code' => 'AR002', 'name' => 'Es Batu', 'unit' => 'kg'],
            ],
            'LAIN_LAIN' => [
                ['code' => 'LL001', 'name' => 'Minyak Goreng', 'unit' => 'L'],
                ['code' => 'LL002', 'name' => 'Tepung Tapioka', 'unit' => 'kg'],
                ['code' => 'LL003', 'name' => 'Tepung Terigu', 'unit' => 'kg'],
            ],
            'BATTER' => [
                ['code' => 'BT001', 'name' => 'Batter Mix A', 'unit' => 'kg'],
                ['code' => 'BT002', 'name' => 'Batter Mix B', 'unit' => 'kg'],
            ],
            'BREADCRUMB' => [
                ['code' => 'BC001', 'name' => 'Breadcrumb Kasar', 'unit' => 'kg'],
                ['code' => 'BC002', 'name' => 'Breadcrumb Halus', 'unit' => 'kg'],
                ['code' => 'BC003', 'name' => 'Breadcrumb Golden', 'unit' => 'kg'],
            ],
            'PACKAGING' => [
                ['code' => 'PK001', 'name' => 'Plastik Inner 500g', 'unit' => 'pcs'],
                ['code' => 'PK002', 'name' => 'Plastik Inner 1kg', 'unit' => 'pcs'],
                ['code' => 'PK003', 'name' => 'Karton Box', 'unit' => 'pcs'],
            ],
        ];

        foreach ($materials as $categoryCode => $items) {
            $category = MaterialCategory::where('code', $categoryCode)->first();
            
            if (!$category) {
                continue;
            }

            foreach ($items as $item) {
                Material::updateOrCreate(
                    ['code' => $item['code']],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'unit' => $item['unit'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\MaterialCategory;
use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'code' => 'DAGING',
                'name' => 'Daging',
                'sort_order' => 1,
                'fields_config' => [
                    'has_chillroom' => true,
                    'has_laska' => true,
                    'has_bowl_cutter' => true,
                ],
            ],
            [
                'code' => 'SEASONING',
                'name' => 'Seasoning',
                'sort_order' => 2,
                'fields_config' => [
                    'has_eximib' => true,
                    'has_nitrogranul' => true,
                ],
            ],
            [
                'code' => 'PREMIX',
                'name' => 'Premix',
                'sort_order' => 3,
                'fields_config' => [
                    'has_marinasi' => true,
                    'has_tumbler' => true,
                ],
            ],
            [
                'code' => 'AIR',
                'name' => 'Air',
                'sort_order' => 4,
                'fields_config' => [
                    'has_drum_settings' => true,
                    'has_vacuum' => true,
                ],
            ],
            [
                'code' => 'LAIN_LAIN',
                'name' => 'Lain-lain',
                'sort_order' => 5,
                'fields_config' => null,
            ],
            [
                'code' => 'BATTER',
                'name' => 'Batter',
                'sort_order' => 6,
                'fields_config' => [
                    'has_revo_former' => true,
                ],
            ],
            [
                'code' => 'BREADCRUMBS',
                'name' => 'Breadcrumbs',
                'sort_order' => 7,
                'fields_config' => null,
            ],
            [
                'code' => 'PRODUK_BATTER',
                'name' => 'Produk & Batter',
                'sort_order' => 8,
                'fields_config' => [
                    'has_reject_tracking' => true,
                ],
            ],
        ];

        foreach ($categories as $category) {
            MaterialCategory::create($category);
        }
    }
}

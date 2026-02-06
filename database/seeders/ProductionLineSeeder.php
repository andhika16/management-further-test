<?php

namespace Database\Seeders;

use App\Models\ProductionLine;
use Illuminate\Database\Seeder;

class ProductionLineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lines = [
            ['code' => 'L1', 'name' => 'Line 1'],
            ['code' => 'L2', 'name' => 'Line 2'],
            ['code' => 'L3', 'name' => 'Line 3'],
            ['code' => 'L4', 'name' => 'Line 4'],
        ];

        foreach ($lines as $line) {
            ProductionLine::create($line);
        }
    }
}

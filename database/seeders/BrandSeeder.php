<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Seed 4 data merek farmasi/produk
     */
    public function run(): void
    {
        $dataBrand = [
            [
                'nama_brand' => 'Kimia Farma',
                'created_at' => '2026-01-01 08:00:00',
                'updated_at' => '2026-01-01 08:00:00',
            ],
            [
                'nama_brand' => 'Kalbe Farma',
                'created_at' => '2026-01-01 08:00:00',
                'updated_at' => '2026-01-01 08:00:00',
            ],
            [
                'nama_brand' => 'Sanbe Farma',
                'created_at' => '2026-01-01 08:00:00',
                'updated_at' => '2026-01-01 08:00:00',
            ],
            [
                'nama_brand' => 'Dexa Medica',
                'created_at' => '2026-01-01 08:00:00',
                'updated_at' => '2026-01-01 08:00:00',
            ],
        ];

        foreach ($dataBrand as $brand) {
            Brand::create($brand);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed 4 data kategori obat/produk
     */
    public function run(): void
    {
        $dataCategory = [
            [
                'nama_category' => 'Antibiotik',
                'deskripsi'     => 'Obat-obatan yang digunakan untuk mengobati infeksi bakteri pada pasien klinik.',
                'created_at'    => '2026-01-01 08:00:00',
                'updated_at'    => '2026-01-01 08:00:00',
            ],
            [
                'nama_category' => 'Analgesik & Antipiretik',
                'deskripsi'     => 'Obat pereda nyeri dan penurun demam untuk pasien klinik umum.',
                'created_at'    => '2026-01-01 08:00:00',
                'updated_at'    => '2026-01-01 08:00:00',
            ],
            [
                'nama_category' => 'Vitamin & Suplemen',
                'deskripsi'     => 'Produk penunjang kesehatan dan imunitas pasien klinik.',
                'created_at'    => '2026-01-01 08:00:00',
                'updated_at'    => '2026-01-01 08:00:00',
            ],
            [
                'nama_category' => 'Obat Lambung & Pencernaan',
                'deskripsi'     => 'Obat untuk menangani gangguan lambung, mual, dan masalah pencernaan.',
                'created_at'    => '2026-01-01 08:00:00',
                'updated_at'    => '2026-01-01 08:00:00',
            ],
        ];

        foreach ($dataCategory as $category) {
            Category::create($category);
        }
    }
}

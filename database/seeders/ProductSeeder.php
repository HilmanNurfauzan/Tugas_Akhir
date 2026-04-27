<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed data produk/obat untuk Klinik Mitra Sejahtera.
     * category_id: 1=Antibiotik, 2=Analgesik&Antipiretik, 3=Vitamin&Suplemen, 4=Obat Lambung
     * brand_id: 1=Kimia Farma, 2=Kalbe Farma, 3=Sanbe Farma, 4=Dexa Medica
     */
    public function run(): void
    {
        $dataProduct = [
            [
                'nama_product' => 'Amoxicillin 500mg',
                'deskripsi'    => 'Antibiotik spektrum luas untuk infeksi saluran pernapasan, telinga, dan saluran kemih.',
                'harga'        => 8500.00,
                'stok'         => 200,
                'satuan'       => 'kapsul',
                'category_id'  => 1,
                'brand_id'     => 1,
                'created_at'   => '2026-01-10 08:00:00',
                'updated_at'   => '2026-01-10 08:00:00',
            ],
            [
                'nama_product' => 'Paracetamol 500mg',
                'deskripsi'    => 'Obat penurun demam dan pereda nyeri ringan hingga sedang.',
                'harga'        => 1500.00,
                'stok'         => 500,
                'satuan'       => 'tablet',
                'category_id'  => 2,
                'brand_id'     => 2,
                'created_at'   => '2026-01-10 08:00:00',
                'updated_at'   => '2026-01-10 08:00:00',
            ],
            [
                'nama_product' => 'Ibuprofen 400mg',
                'deskripsi'    => 'Obat anti-inflamasi non-steroid untuk pereda nyeri dan demam.',
                'harga'        => 3500.00,
                'stok'         => 300,
                'satuan'       => 'tablet',
                'category_id'  => 2,
                'brand_id'     => 3,
                'created_at'   => '2026-01-10 08:00:00',
                'updated_at'   => '2026-01-10 08:00:00',
            ],
            [
                'nama_product' => 'Vitamin C 1000mg',
                'deskripsi'    => 'Suplemen vitamin C untuk meningkatkan daya tahan tubuh dan imunitas pasien.',
                'harga'        => 5000.00,
                'stok'         => 400,
                'satuan'       => 'tablet',
                'category_id'  => 3,
                'brand_id'     => 2,
                'created_at'   => '2026-01-10 08:00:00',
                'updated_at'   => '2026-01-10 08:00:00',
            ],
            [
                'nama_product' => 'Omeprazole 20mg',
                'deskripsi'    => 'Obat penghambat pompa proton untuk mengatasi tukak lambung dan GERD.',
                'harga'        => 6000.00,
                'stok'         => 250,
                'satuan'       => 'kapsul',
                'category_id'  => 4,
                'brand_id'     => 4,
                'created_at'   => '2026-01-10 08:00:00',
                'updated_at'   => '2026-01-10 08:00:00',
            ],
            [
                'nama_product' => 'Ciprofloxacin 500mg',
                'deskripsi'    => 'Antibiotik golongan fluorokuinolon untuk infeksi saluran kemih dan infeksi berat.',
                'harga'        => 12000.00,
                'stok'         => 150,
                'satuan'       => 'tablet',
                'category_id'  => 1,
                'brand_id'     => 4,
                'created_at'   => '2026-01-10 08:00:00',
                'updated_at'   => '2026-01-10 08:00:00',
            ],
        ];

        foreach ($dataProduct as $product) {
            Product::create($product);
        }
    }
}

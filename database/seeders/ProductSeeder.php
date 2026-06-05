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
                'nama_produk' => 'Amoxicillin 500mg',
                'kategori'    => 'Antibiotik',
                'harga'        => 8500.00,
                'stok'         => 200,
                'gambar'       => null,
            ],
            [
                'nama_produk' => 'Paracetamol 500mg',
                'kategori'    => 'Analgesik & Antipiretik',
                'harga'        => 1500.00,
                'stok'         => 500,
                'gambar'       => null,
            ],
            [
                'nama_produk' => 'Ibuprofen 400mg',
                'kategori'    => 'Analgesik & Antipiretik',
                'harga'        => 3500.00,
                'stok'         => 300,
                'gambar'       => null,
            ],
            [
                'nama_produk' => 'Vitamin C 1000mg',
                'kategori'    => 'Vitamin & Suplemen',
                'harga'        => 5000.00,
                'stok'         => 400,
                'gambar'       => null,
            ],
            [
                'nama_produk' => 'Omeprazole 20mg',
                'kategori'    => 'Obat Lambung',
                'harga'        => 6000.00,
                'stok'         => 250,
                'gambar'       => null,
            ],
            [
                'nama_produk' => 'Ciprofloxacin 500mg',
                'kategori'    => 'Antibiotik',
                'harga'        => 12000.00,
                'stok'         => 150,
                'gambar'       => null,
            ],
        ];

        foreach ($dataProduct as $product) {
            Product::create($product);
        }
    }
}

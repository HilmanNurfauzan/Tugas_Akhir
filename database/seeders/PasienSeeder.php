<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    /**
     * Jalankan seeder dengan 8 data pasien dari tampilan statis.
     */
    public function run(): void
    {
        $dataPasien = [
            [
                'nama'          => 'Ahmad Fauzi',
                'umur'          => 34,
                'jenis_kelamin' => 'Laki-laki',
                'no_telepon'    => '0812-3456-7890',
                'keluhan'       => 'Demam tinggi dan batuk',
                'status'        => 'Sudah Diperiksa',
                'created_at'    => '2026-02-24 08:00:00',
                'updated_at'    => '2026-02-24 08:00:00',
            ],
            [
                'nama'          => 'Siti Nurhaliza',
                'umur'          => 28,
                'jenis_kelamin' => 'Perempuan',
                'no_telepon'    => '0856-1234-5678',
                'keluhan'       => 'Sakit kepala berulang',
                'status'        => 'Menunggu',
                'created_at'    => '2026-02-24 09:00:00',
                'updated_at'    => '2026-02-24 09:00:00',
            ],
            [
                'nama'          => 'Budi Santoso',
                'umur'          => 45,
                'jenis_kelamin' => 'Laki-laki',
                'no_telepon'    => '0878-9012-3456',
                'keluhan'       => 'Nyeri sendi lutut',
                'status'        => 'Dalam Pemeriksaan',
                'created_at'    => '2026-02-23 08:00:00',
                'updated_at'    => '2026-02-23 08:00:00',
            ],
            [
                'nama'          => 'Dewi Anggraini',
                'umur'          => 22,
                'jenis_kelamin' => 'Perempuan',
                'no_telepon'    => '0813-5678-9012',
                'keluhan'       => 'Alergi kulit',
                'status'        => 'Sudah Diperiksa',
                'created_at'    => '2026-02-23 10:00:00',
                'updated_at'    => '2026-02-23 10:00:00',
            ],
            [
                'nama'          => 'Rina Susanti',
                'umur'          => 31,
                'jenis_kelamin' => 'Perempuan',
                'no_telepon'    => '0821-4567-8901',
                'keluhan'       => 'Gangguan pencernaan',
                'status'        => 'Sudah Diperiksa',
                'created_at'    => '2026-02-22 08:00:00',
                'updated_at'    => '2026-02-22 08:00:00',
            ],
            [
                'nama'          => 'Hendra Wijaya',
                'umur'          => 52,
                'jenis_kelamin' => 'Laki-laki',
                'no_telepon'    => '0857-6789-0123',
                'keluhan'       => 'Tekanan darah tinggi',
                'status'        => 'Menunggu',
                'created_at'    => '2026-02-22 11:00:00',
                'updated_at'    => '2026-02-22 11:00:00',
            ],
            [
                'nama'          => 'Maya Putri',
                'umur'          => 19,
                'jenis_kelamin' => 'Perempuan',
                'no_telepon'    => '0838-9012-3456',
                'keluhan'       => 'Flu dan radang tenggorokan',
                'status'        => 'Dalam Pemeriksaan',
                'created_at'    => '2026-02-21 08:00:00',
                'updated_at'    => '2026-02-21 08:00:00',
            ],
            [
                'nama'          => 'Andi Prasetyo',
                'umur'          => 40,
                'jenis_kelamin' => 'Laki-laki',
                'no_telepon'    => '0819-0123-4567',
                'keluhan'       => 'Kontrol rutin diabetes',
                'status'        => 'Sudah Diperiksa',
                'created_at'    => '2026-02-21 13:00:00',
                'updated_at'    => '2026-02-21 13:00:00',
            ],
        ];

        foreach ($dataPasien as $pasien) {
            Pasien::create($pasien);
        }
    }
}

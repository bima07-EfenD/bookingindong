<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\FacilityCategory;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run()
    {
        // Get categories
        $futsalCat = FacilityCategory::where('nama', 'Futsal')->first();
        $basketCat = FacilityCategory::where('nama', 'Basket')->first();
        $badmintonCat = FacilityCategory::where('nama', 'Badminton')->first();
        $voliCat = FacilityCategory::where('nama', 'Voli')->first();
        $tennisCat = FacilityCategory::where('nama', 'Tennis')->first();

        $facilities = [
            [
                'category_id' => $futsalCat->id ?? 1,
                'nama' => 'Lapangan Futsal Elphasindo',
                'deskripsi' => 'Lapangan futsal indoor dengan rumput sintetis berkualitas tinggi',
                'alamat' => 'Jl. Futsal No. 1',
                'kapasitas' => 20,
                'harga_per_hari' => 100000,
                'gambar' => 'futsal-a.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $futsalCat->id ?? 1,
                'nama' => 'Lapangan Futsal Zona',
                'deskripsi' => 'Lapangan futsal outdoor dengan lantai vinyl profesional',
                'alamat' => 'Jl. Futsal No. 2',
                'kapasitas' => 22,
                'harga_per_hari' => 120000,
                'gambar' => 'futsal-b.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $basketCat->id ?? 2,
                'nama' => 'Lapangan Basket Garuda',
                'deskripsi' => 'Lapangan basket indoor dengan lantai kayu maple',
                'alamat' => 'Jl. Basket No. 1',
                'kapasitas' => 15,
                'harga_per_hari' => 150000,
                'gambar' => 'basket-a.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $basketCat->id ?? 2,
                'nama' => 'Lapangan Basket PKPSO',
                'deskripsi' => 'Lapangan basket outdoor dengan lantai rubber',
                'alamat' => 'Jl. Basket No. 2',
                'kapasitas' => 16,
                'harga_per_hari' => 130000,
                'gambar' => 'basket-b.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $badmintonCat->id ?? 3,
                'nama' => 'Lapangan Badminton United',
                'deskripsi' => 'Lapangan badminton indoor dengan lantai vinyl khusus',
                'alamat' => 'Jl. Badminton No. 1',
                'kapasitas' => 10,
                'harga_per_hari' => 80000,
                'gambar' => 'badminton-a.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $badmintonCat->id ?? 3,
                'nama' => 'Lapangan Badminton Rust',
                'deskripsi' => 'Lapangan badminton indoor dengan pencahayaan standar turnamen',
                'alamat' => 'Jl. Badminton No. 2',
                'kapasitas' => 10,
                'harga_per_hari' => 85000,
                'gambar' => 'badminton-b.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $voliCat->id ?? 4,
                'nama' => 'Lapangan Voli Blade',
                'deskripsi' => 'Lapangan voli indoor dengan lantai taraflex',
                'alamat' => 'Jl. Voli No. 1',
                'kapasitas' => 18,
                'harga_per_hari' => 110000,
                'gambar' => 'voli-a.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $voliCat->id ?? 4,
                'nama' => 'Lapangan Voli Papuma',
                'deskripsi' => 'Lapangan voli outdoor dengan pasir pantai',
                'alamat' => 'Jl. Voli No. 2',
                'kapasitas' => 20,
                'harga_per_hari' => 90000,
                'gambar' => 'voli-b.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $tennisCat->id ?? 5,
                'nama' => 'Lapangan Tennis Gor',
                'deskripsi' => 'Lapangan tennis outdoor dengan hard court',
                'alamat' => 'Jl. Tennis No. 1',
                'kapasitas' => 4,
                'harga_per_hari' => 200000,
                'gambar' => 'tennis-a.jpeg',
                'status' => true,
            ],
            [
                'category_id' => $tennisCat->id ?? 5,
                'nama' => 'Lapangan Tennis Excelso',
                'deskripsi' => 'Lapangan tennis indoor dengan lantai synthetic',
                'alamat' => 'Jl. Tennis No. 2',
                'kapasitas' => 4,
                'harga_per_hari' => 180000,
                'gambar' => 'tennis-b.jpeg',
                'status' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}

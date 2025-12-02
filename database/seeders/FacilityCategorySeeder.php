<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FacilityCategory;

class FacilityCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'nama' => 'Aula Serbaguna',
                'deskripsi' => 'Ruang aula yang dapat digunakan untuk berbagai acara seperti pertemuan, workshop, seminar, dan kegiatan sosial lainnya.',
                'icon' => 'fa-home'
            ],
            [
                'nama' => 'Ruang Meeting',
                'deskripsi' => 'Ruang tertutup yang dilengkapi dengan meja, kursi, dan peralatan presentasi untuk pertemuan bisnis dan rapat kerja.',
                'icon' => 'fa-handshake'
            ],
            [
                'nama' => 'Ruang Workshop',
                'deskripsi' => 'Ruang dengan peralatan lengkap untuk kegiatan workshop, pelatihan, dan pembelajaran praktis.',
                'icon' => 'fa-tools'
            ],
            [
                'nama' => 'Studio Foto',
                'deskripsi' => 'Studio profesional dengan pencahayaan dan latar belakang berkualitas untuk pemotretan dan produksi konten visual.',
                'icon' => 'fa-camera'
            ],
            [
                'nama' => 'Studio Musik',
                'deskripsi' => 'Ruang studio musik dengan akustik profesional dan peralatan recording untuk recording dan rehearsal band.',
                'icon' => 'fa-music'
            ],
            [
                'nama' => 'GOR / Indoor Hall',
                'deskripsi' => 'Gedung olahraga dalam ruangan yang dapat digunakan untuk berbagai aktivitas olahraga dan acara indoor lainnya.',
                'icon' => 'fa-basketball'
            ]
        ];

        foreach ($categories as $category) {
            FacilityCategory::create($category);
        }
    }
}

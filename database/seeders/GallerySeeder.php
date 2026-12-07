<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Dashboard Analitik Klien',
                'description' => 'Tampilan dashboard data analytics yang kami bangun untuk klien retail.',
                'image' => 'images/services/data-analytics.jpg',
            ],
            [
                'title' => 'Tim di Kantor Bogor',
                'description' => 'Suasana kerja tim Anubiz Digital di kantor Jl. Pajajaran, Bogor.',
                'image' => 'images/services/it-consulting.png',
            ],
            [
                'title' => 'Aplikasi Mobile Klien',
                'description' => 'Prototipe aplikasi mobile untuk klien logistik.',
                'image' => 'images/services/aplikasi-mobile.jpg',
            ],
        ];

        foreach ($items as $item) {
            Gallery::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}

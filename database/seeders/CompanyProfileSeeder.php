<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'PT Anubiz Digital Solusi',
                'tagline' => 'Mitra Transformasi Digital Terpercaya',
                'description' => 'PT Anubiz Digital Solusi berdiri sejak 2018 dan bergerak di bidang pengembangan perangkat lunak, infrastruktur cloud, serta konsultasi teknologi informasi. Kami melayani klien dari berbagai industri, mulai dari startup hingga korporasi.',
                'vision' => 'Menjadi mitra teknologi terpercaya bagi bisnis di seluruh Indonesia.',
                'mission' => 'Menghadirkan solusi digital berkualitas, aman, dan terjangkau.',
                'address' => 'Jl. Pajajaran No. 10, Bogor',
                'phone' => '087840056800',
                'email' => 'info@rahmansyah.muhammadnoor',
                'founded_year' => 2018,
                'logo' => null,
            ]
        );
    }
}

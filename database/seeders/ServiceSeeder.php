<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Pengembangan Website', 'slug' => 'pengembangan-website', 'category' => 'Web',
             'description' => 'Pembuatan website company profile, landing page, dan sistem informasi berbasis Laravel yang responsif.',
             'price' => 5000000, 'duration' => '2-4 minggu', 'image' => 'images/services/pengembangan-website.png'],

            ['name' => 'Aplikasi Mobile', 'slug' => 'aplikasi-mobile', 'category' => 'Mobile',
             'description' => 'Aplikasi Android dan iOS dengan performa tinggi dan antarmuka yang nyaman digunakan.',
             'price' => 15000000, 'duration' => '6-10 minggu', 'image' => 'images/services/aplikasi-mobile.jpg'],

            ['name' => 'Sistem ERP', 'slug' => 'sistem-erp', 'category' => 'Enterprise',
             'description' => 'Integrasi keuangan, inventori, SDM, dan penjualan dalam satu platform terpadu.',
             'price' => 50000000, 'duration' => '3-6 bulan', 'image' => 'images/services/sistem-erp.jpg'],

            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design', 'category' => 'Desain',
             'description' => 'Riset pengguna, wireframe, dan prototype interaktif untuk produk digital Anda.',
             'price' => 3500000, 'duration' => '1-3 minggu', 'image' => 'images/services/ui-ux-design.jpg'],

            ['name' => 'Cloud dan Hosting', 'slug' => 'cloud-hosting', 'category' => 'Infrastruktur',
             'description' => 'Penyediaan server cloud, deployment otomatis, dan monitoring 24/7.',
             'price' => 1500000, 'duration' => '1 minggu', 'image' => 'images/services/cloud-hosting.jpg'],

            ['name' => 'Keamanan Siber', 'slug' => 'keamanan-siber', 'category' => 'Keamanan',
             'description' => 'Audit keamanan, penetration testing, dan perlindungan data perusahaan.',
             'price' => 8000000, 'duration' => '2-3 minggu', 'image' => 'images/services/keamanan-siber.png'],

            ['name' => 'Data Analytics', 'slug' => 'data-analytics', 'category' => 'Data',
             'description' => 'Dashboard bisnis dan analisis data untuk mendukung keputusan strategis.',
             'price' => 10000000, 'duration' => '3-5 minggu', 'image' => 'images/services/data-analytics.jpg'],

            ['name' => 'Digital Marketing', 'slug' => 'digital-marketing', 'category' => 'Marketing',
             'description' => 'SEO, iklan digital, dan pengelolaan media sosial untuk meningkatkan brand.',
             'price' => 4000000, 'duration' => 'Bulanan', 'image' => 'images/services/digital-marketing.png'],

            ['name' => 'IT Consulting', 'slug' => 'it-consulting', 'category' => 'Konsultasi',
             'description' => 'Konsultasi transformasi digital dan perencanaan arsitektur teknologi.',
             'price' => 2500000, 'duration' => '1-2 minggu', 'image' => 'images/services/it-consulting.png'],

            ['name' => 'Maintenance dan Support', 'slug' => 'maintenance-support', 'category' => 'Support',
             'description' => 'Perawatan sistem, perbaikan bug, dan dukungan teknis berkelanjutan.',
             'price' => 2000000, 'duration' => 'Bulanan', 'image' => 'images/services/maintenance-support.png'],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
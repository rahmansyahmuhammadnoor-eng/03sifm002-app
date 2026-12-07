<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => '5 Alasan Website Company Profile Penting untuk Bisnis Anda',
                'slug' => '5-alasan-website-company-profile-penting-untuk-bisnis-anda',
                'category' => 'Web',
                'excerpt' => 'Website company profile bukan sekadar brosur digital. Ini lima alasan mengapa setiap bisnis membutuhkannya.',
                'content' => "Website company profile adalah wajah digital sebuah perusahaan. Calon klien pertama kali menilai kredibilitas bisnis dari websitenya.\n\nPertama, website meningkatkan kepercayaan. Perusahaan dengan website profesional terlihat lebih serius dan dapat diandalkan.\n\nKedua, website bekerja 24 jam. Informasi layanan, portofolio, dan kontak selalu tersedia kapan pun dibutuhkan.\n\nKetiga, website mendukung pemasaran digital. Konten yang dioptimasi SEO mendatangkan calon klien dari mesin pencari.\n\nKeempat, website memudahkan komunikasi. Formulir kontak dan integrasi WhatsApp mempercepat calon klien menghubungi tim Anda.\n\nKelima, website membedakan Anda dari kompetitor yang belum memiliki kehadiran digital yang kuat.",
                'image' => 'images/services/pengembangan-website.png',
                'published_at' => '2026-11-10 09:00:00',
            ],
            [
                'title' => 'Mengenal Cloud Hosting: Solusi Server Modern untuk Perusahaan',
                'slug' => 'mengenal-cloud-hosting-solusi-server-modern-untuk-perusahaan',
                'category' => 'Infrastruktur',
                'excerpt' => 'Cloud hosting menawarkan skalabilitas, keamanan, dan biaya yang lebih efisien dibanding server tradisional.',
                'content' => "Cloud hosting memindahkan server perusahaan ke infrastruktur cloud yang dikelola penyedia profesional.\n\nKeuntungan utamanya adalah skalabilitas: kapasitas server dapat dinaikkan saat trafik meningkat, lalu diturunkan kembali saat sepi, sehingga biaya mengikuti pemakaian.\n\nDari sisi keamanan, penyedia cloud menyediakan enkripsi, backup otomatis, dan pemantauan 24/7 yang sulit dicapai server sendiri dengan anggaran terbatas.\n\nBagi perusahaan yang sedang bertumbuh, cloud hosting adalah fondasi yang tepat sebelum berinvestasi pada infrastruktur sendiri.",
                'image' => 'images/services/cloud-hosting.jpg',
                'published_at' => '2026-11-24 09:00:00',
            ],
            [
                'title' => 'SEO untuk Pemula: Cara Website Anda Ditemukan di Google',
                'slug' => 'seo-untuk-pemula-cara-website-anda-ditemukan-di-google',
                'category' => 'Marketing',
                'excerpt' => 'SEO bukan sulap. Ini langkah-langkah dasar agar website perusahaan muncul di halaman pertama Google.',
                'content' => "Search Engine Optimization (SEO) adalah rangkaian upaya agar website muncul di hasil pencarian Google untuk kata kunci yang relevan.\n\nLangkah pertama adalah riset kata kunci: pahami apa yang dicari calon pelanggan Anda.\n\nLangkah kedua, buat konten berkualitas yang menjawab kebutuhan mereka, dengan judul dan struktur yang jelas.\n\nLangkah ketiga, perhatikan kecepatan website dan tampilan mobile, karena keduanya memengaruhi peringkat.\n\nTerakhir, bangun tautan dari situs lain yang relevan. SEO adalah investasi jangka panjang: hasilnya tidak instan, tetapi bertahan lama.",
                'image' => 'images/services/digital-marketing.png',
                'published_at' => '2026-12-01 09:00:00',
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }
}

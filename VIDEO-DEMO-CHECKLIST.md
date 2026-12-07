# Checklist Video Demo (Screen Recording)
## Tugas Project Sebelum UAS — Backend Company Profile (PT Anubiz Digital Solusi)

Rekam layar saat menjalankan sistem di `http://127.0.0.1:8000`.
Urutkan sesuai daftar di bawah — ini urutan yang diminta PDF tugas.
Beri jeda 2–3 detik di setiap langkah agar jelas di video.

## Persiapan sebelum merekam
- [ ] Server sudah jalan: `php artisan serve`
- [ ] Database sudah di-seed: `php artisan migrate --seed`
- [ ] Siapkan satu file gambar (JPG/PNG) untuk diunggah
- [ ] Buka browser di `http://127.0.0.1:8000`

## Yang wajib tampil di video (sesuai PDF tugas)
- [ ] **1. Login** — buka `/login`, masukkan email `admin@anubizdigital.id`
      dan password `admin123`, klik Masuk.
      (Boleh juga menunjukkan dulu login gagal dengan password salah.)
- [ ] **2. Dashboard** — halaman `/admin` tampil dengan jumlah Artikel (3),
      Layanan (10), Galeri (3), dan menu pengelolaan.
- [ ] **3. Tambah Data** — buka Artikel > Tambah Artikel, isi judul,
      kategori, isi artikel, lalu **unggah gambar**, klik Simpan.
      Tunjukkan artikel baru muncul di daftar.
- [ ] **4. Ubah Data** — klik Ubah pada salah satu artikel/layanan,
      ganti judul atau harga, klik Simpan. Tunjukkan data berubah.
- [ ] **5. Hapus Data** — klik Hapus pada satu data (mis. artikel yang
      baru dibuat), konfirmasi, tunjukkan data hilang dari daftar.
- [ ] **6. Upload File/Gambar** — sudah tercakup di langkah 3, tapi
      pastikan proses memilih file dari komputer terlihat jelas di video.
- [ ] **7. Cetak Report PDF** — klik tombol "Cetak PDF" di daftar Artikel
      (atau Layanan). Tunjukkan file PDF terunduh dan terbuka.
- [ ] **8. Logout** — klik tombol Logout di menu atas halaman admin.
      Tunjukkan kembali ke halaman Beranda dan `/admin` sudah tidak
      bisa dibuka tanpa login.

## Tambahan (nilai tambah, opsional tapi disarankan)
- [ ] Tunjukkan halaman publik baru: `/artikel` dan `/galeri`.
- [ ] Tunjukkan halaman Ubah Profil Perusahaan (`/admin/profil`).
- [ ] Tunjukkan pesan validasi: coba simpan form dengan judul kosong,
      tunjukkan pesan error muncul dan data tidak tersimpan.

## Setelah merekam
- [ ] Simpan video (format MP4).
- [ ] Upload video ke Google Drive, atur berbagi "Siapa saja yang
      memiliki link dapat melihat".
- [ ] Salin link Google Drive ke lembar identitas
      (`lembar-identitas-project-rekayasa-web.docx`).
- [ ] Upload source code project ke GitHub (repository Public),
      salin link repository ke lembar identitas.
- [ ] (Bonus, opsional) Deploy ke Wasmer lewat repository GitHub,
      salin link `https://<nama>-app.wasmer.app` ke lembar identitas.

# SkillUp — Portal Edukasi Interaktif Berbasis Web

**SkillUp** adalah aplikasi web pembelajaran interaktif dwibahasa (**Indonesia & English**) yang dibangun menggunakan **Laravel 13**, **SQLite**, **Blade**, **CSS3**, **JavaScript**, dan **Three.js**, serta di-host secara live di **Wasmer Edge**.

- **Live Demo (Wasmer Edge):** https://skillup-portal.wasmer.app
- **Repository GitHub:** https://github.com/misbah250770-ship-it/SkillUp-

## Fitur Utama
- **Landing Page Editorial & Interaktif:** Hero editorial, partikel kanvas interaktif (siluet topi wisuda & buku), objek 3D Three.js dengan parallax cursor (+ fallback SVG), marquee raksasa reaktif kecepatan scroll, carousel kursus efek kaca (*glassmorphism*) drag/swipe, reveal-on-scroll, counter statistik, 3D tilt, tombol magnetik, kursor kustom desktop, dan mode terang/gelap.
- **Dwibahasa Penuh (ID | EN):** Tombol ganti bahasa di navbar yang menyimpan preferensi ke session dan cookie, menerjemahkan antarmuka maupun konten kursus, modul, materi, dan kuis.
- **Katalog & Detail Kursus:** Pencarian, filter kategori dan level, pengurutan, bookmark kursus, kurikulum terstruktur, ulasan & rating, serta forum diskusi tanya jawab.
- **Dashboard & Ruang Belajar Siswa:** Pelacakan progres (%), *continue learning*, streak harian, XP & level, lencana (*badges*), papan peringkat mingguan, video YouTube embed, catatan pribadi tersimpan di SQLite, tombol *Mark as Complete*, kuis interaktif berwaktu dengan umpan balik instan, dan **sertifikat HTML5 Canvas otomatis** saat kursus mencapai 100% (unduh PNG / cetak PDF).
- **Portal Admin Terpisah (`/admin`):** Ringkasan KPI & distribusi kategori, CRUD kategori, kursus, modul, pelajaran, kuis + soal, manajemen pengguna, serta moderasi ulasan, forum diskusi, dan pesan kontak.

## Akun Demo
- **Admin:** `admin@skillup.test` / `Admin12345` (login melalui `/admin/login` atau `/login`)
- **Siswa:** `siswa@skillup.test` / `Siswa12345` (login melalui `/login`)

## Menjalankan Secara Lokal
```bash
git clone https://github.com/misbah250770-ship-it/SkillUp-.git
cd SkillUp-
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Deploy Ulang ke Wasmer Edge
1. Pastikan `wasmer` CLI sudah login (`wasmer whoami`) dan file `.env`, `wasmer.toml`, `app.yaml`, `.wasmerignore`, serta `database/seed_snapshot.db` tersedia.
2. Jalankan perintah ringkas berikut:
```bash
composer install --no-dev --optimize-autoloader --no-interaction
php artisan optimize:clear
wasmer deploy --non-interactive --publish-package --bump
```
Aplikasi berjalan menggunakan runtime PHP 8.3.4 WASI dengan document root `/app/public`, polyfill WASI (`app/Support/polyfills.php`), dan fallback otomatis SQLite ke direktori sementara sistem saat filesystem paket bersifat read-only.

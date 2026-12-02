# SkillUp — Portal Edukasi Interaktif Berbasis Web

**SkillUp** adalah aplikasi web pembelajaran interaktif dwibahasa (**Indonesia & English**) yang dibangun menggunakan **Laravel 13**, **SQLite**, **Blade**, **CSS modern**, **JavaScript**, dan **Three.js**, serta dirancang siap deploy ke **Wasmer Edge**.

## Fitur Utama
- **Landing Page Editorial & Interaktif:** Hero editorial, partikel kanvas interaktif (pembentukan siluet topi wisuda/buku), objek 3D Three.js dengan parallax cursor (+ fallback SVG), marquee raksasa reaktif kecepatan scroll, carousel kursus efek kaca (glassmorphism) drag/swipe, reveal-on-scroll, counter statistik, 3D tilt, tombol magnetik, kursor kustom desktop, dan mode terang/gelap.
- **Dwibahasa Penuh (ID | EN):** Tombol ganti bahasa di navbar yang menyimpan preferensi ke session dan cookie, menerjemahkan antarmuka maupun konten kursus/materi/kuis.
- **Katalog & Detail Kursus:** Pencarian, filter kategori dan level, pengurutan, bookmark kursus, kurikulum terstruktur, ulasan & rating, serta forum diskusi tanya jawab.
- **Dashboard & Ruang Belajar Siswa:** Pelacakan progres (%), continue learning, streak harian, XP & level, lencana (badges), papan peringkat mingguan, video YouTube embed, catatan pribadi tersimpan di database, tombol *Mark as Complete*, kuis interaktif berwaktu dengan penjelasan instan, dan **sertifikat HTML5 Canvas otomatis** saat kursus mencapai 100% (unduh PNG / cetak PDF).
- **Portal Admin Terpisah (`/admin`):** Ringkasan KPI & distribusi kategori, CRUD kategori, kursus, modul, pelajaran, kuis + soal, manajemen pengguna, serta moderasi ulasan, forum diskusi, dan pesan kontak.

## Akun Demo
- **Admin:** `admin@skillup.test` / `Admin12345` (login melalui `/admin/login` atau `/login`)
- **Siswa:** `siswa@skillup.test` / `Siswa12345` (login melalui `/login`)

## Menjalankan Secara Lokal
```bash
composer install
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Deploy ke Wasmer Edge
1. Pastikan file `.env`, `wasmer.toml`, `app.yaml`, dan `database/database.sqlite` (sudah ter-seed) tersedia.
2. Jalankan perintah deploy:
```bash
wasmer deploy
```
Aplikasi berjalan menggunakan runtime PHP 8.3 WASI dengan document root `/app/public` dan fallback otomatis SQLite runtime jika filesystem paket bersifat read-only.

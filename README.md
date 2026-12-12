# CalmSpace.app

Website digital wellbeing dan produktivitas berbasis PHP + MySQL.

## Kebutuhan
- XAMPP (Apache dan MySQL)
- Visual Studio Code
- Browser modern

## Instalasi
1. Ekstrak folder `CalmSpace` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih file `database/calmspace.sql`, lalu klik **Import** / **Go**.
5. Periksa pengaturan database di `config/koneksi.php`. Default XAMPP: user `root`, password kosong.
6. Buka `http://localhost/CalmSpace/`.

## Struktur folder
- `index.php` — dashboard Focus & Breathing Studio
- `journal.php` — Mood & Stress Journal
- `coach.php` — rekomendasi self-care otomatis
- `reports.php` — laporan aktivitas
- `api/` — endpoint penyimpanan sesi fokus dan istirahat mata
- `config/` — koneksi database
- `database/` — file SQL untuk phpMyAdmin
- `assets/css/` — desain website
- `assets/js/` — timer, suara, pernapasan, dan interaksi

## Catatan fitur
- Timer Pomodoro dan panduan pernapasan berjalan di browser.
- Suara latar dibuat memakai Web Audio API; klik Putar untuk mengaktifkan audio.
- Catatan jurnal, sesi fokus, dan istirahat mata disimpan ke MySQL.
- Coach pada versi ini memakai rekomendasi berbasis pilihan, bukan model AI/API eksternal.
- Mode 20-20-20 menjalankan pengingat 20 detik dan mencatat jeda setelah selesai. Untuk kebiasaan lengkap, ikuti aturan 20-20-20: setiap 20 menit, alihkan pandangan ke objek sekitar 20 kaki selama 20 detik.

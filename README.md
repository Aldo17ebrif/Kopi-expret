# kopi_expert
Implementasi Sistem Pakar Rekomendasi Minuman Kopi Berbasis Website (PHP 8.0.30)  
Direkomendasikan dijalankan di XAMPP (Apache + MySQL).

## Isi paket
- folder includes/ (config, ForwardChaining, header/footer)
- admin/ (login, dashboard, manajemen sederhana)
- assets/ (css/js placeholders)
- index.php, konsultasi.php, proses_inferensi.php, hasil.php, about.php
- database/kopi_expert_full.sql

## Default admin credentials
username: admin
password: admin123

## Cara instalasi
1. Ekstrak folder `kopi_expert` ke dalam `htdocs` XAMPP (path: htdocs/kopi_expert)
2. Start Apache & MySQL via XAMPP Control Panel
3. Buka phpMyAdmin -> import -> pilih file `database/kopi_expert_full.sql`
4. Buka browser: http://localhost/kopi_expert/
5. Untuk admin: http://localhost/kopi_expert/admin/login.php

## Catatan
- File Bootstrap CSS/JS disertakan sebagai link lokal ke assets; jika tidak muncul, letakkan Bootstrap v5 CSS/JS pada assets/css dan assets/js atau gunakan CDN langsung di header.php
- Sistem menggunakan forward chaining sederhana dengan partial-match scoring. Skor ditampilkan dalam skala 1-10.
- Jika ingin memperbaiki keamanan: ubah mekanisme login, enkripsi password, dan gunakan prepared statements untuk semua query yang menerima input pengguna.

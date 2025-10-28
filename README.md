# UNPAM Esport Tournament Web

Aplikasi web sederhana untuk informasi turnamen, pendaftaran peserta, dan daftar tim/players. Dibangun dengan PHP (prosedural) dan MySQL, menggunakan komponen `include` untuk header/footer serta stylesheet terpadu.

## Fitur
- Halaman Home, Information, Tournament (Form Pendaftaran), Team List, About
- Penyimpanan pendaftaran ke database (tabel `mahasiswa`)
- Tampilan modern dengan satu CSS terpadu (`assets/css/main.css`)
- Navigasi aktif otomatis, layout responsive, dan kartu/glassmorphism

## Struktur Folder
```
webku/
├─ index.php
├─ information.php
├─ tournament.php
├─ team_list.php
├─ about.php
├─ tambah.php               # Handler submit form pendaftaran
├─ include/
│  ├─ header.php
│  ├─ footer.php
│  └─ functions.php         # Koneksi dan fungsi DB
├─ assets/
│  ├─ css/
│  │  └─ main.css
│  └─ images/
│     ├─ bghome.png
│     ├─ mlbb.jpg
│     ├─ pubgm.jpg
│     ├─ efb.jpg
│     └─ ff.jpg
└─ screenshoot web/         # Screenshot aplikasi
   ├─ Screenshot (631).png
   ├─ Screenshot (632).png
   ├─ Screenshot (633).png
   ├─ Screenshot (634).png
   └─ Screenshot (635).png
```

## Kebutuhan Sistem
- XAMPP/LAMPP/WAMP (PHP 7.4+), MySQL
- Browser modern

## Instalasi & Menjalankan (XAMPP)
1. Salin folder `webku` ke `htdocs` (sudah pada path `c:\xampp\htdocs\webku`).
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buat database `phpdasar` (nama default dari `include/functions.php`).
4. Buat tabel `mahasiswa` (skema contoh di bawah) atau sesuaikan nama DB di `include/functions.php`.
5. Akses di browser: `http://localhost/webku/`.

### Skema Tabel (Contoh)
```sql
CREATE TABLE mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  nim VARCHAR(50) NOT NULL,
  email VARCHAR(100) NULL,
  jurusan VARCHAR(100) NOT NULL,
  turnamen VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Konfigurasi Koneksi DB
Edit `include/functions.php` sesuai kredensial lokal Anda:
```php
$conn = mysqli_connect("localhost", "root", "", "phpdasar");
```
- Ubah host/user/password/nama_db jika diperlukan.

## Alur Pendaftaran
- Pengguna mengisi form di `tournament.php`.
- `tambah.php` memproses POST dan menyimpan ke tabel `mahasiswa` lewat fungsi `daftar()`.
- `team_list.php` menampilkan data yang tersimpan menggunakan fungsi `query()`.

## Screenshot
Di bawah ini beberapa tangkapan layar dari aplikasi (tersimpan di folder `screenshoot web`):

![Screenshot 631](screenshoot%20web/Screenshot%20(631).png)
![Screenshot 632](screenshoot%20web/Screenshot%20(632).png)
![Screenshot 633](screenshoot%20web/Screenshot%20(633).png)
![Screenshot 634](screenshoot%20web/Screenshot%20(634).png)
![Screenshot 635](screenshoot%20web/Screenshot%20(635).png)

## Catatan Keamanan
- Contoh ini menggunakan kredensial DB default XAMPP. Untuk produksi, gunakan user/password yang aman.
- Validasi input dan sanitasi tambahan disarankan untuk mencegah SQL Injection/ XSS.

## Lisensi
Proyek ini untuk keperluan pembelajaran/demonstrasi internal. Sesuaikan lisensi sesuai kebutuhan Anda.

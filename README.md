# Lab9Web - Praktikum 9: PHP Modular

**Nama**  : [RIFKI ADE TIA]
**NIM**   : [312510334]
**Kelas** : [I253C]
**Mata Kuliah** : Pemrograman Web

---

## 1. Tujuan Project

Project ini adalah hasil Praktikum 9 (PHP Modular). Tujuannya:

1. Memahami modularisasi program dan manfaatnya.
2. Membedakan `include`, `require`, `include_once`, dan `require_once`.
3. Membuat template halaman (header dan footer) yang dipakai bersama.
4. Membuat dan memakai function PHP dengan parameter dan nilai return.
5. Menyusun struktur direktori aplikasi PHP secara modular.
6. Menerapkan routing berbasis parameter URL dengan whitelist dan halaman 404.
7. Mengintegrasikan modularisasi dan routing ke aplikasi CRUD database.

## 2. Kebutuhan Perangkat

- XAMPP atau Laragon (Apache, MySQL/MariaDB, PHP 8.x)
- Browser (Chrome, Edge, atau Firefox)
- Visual Studio Code
- Git dan akun GitHub
- Opsional: modul `mod_rewrite` aktif (untuk URL rewrite)

## 3. Cara Menjalankan Aplikasi

1. Clone atau salin folder `Lab9Web` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, lalu Start **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Klik tab **Impor**, pilih file `database.sql`, lalu klik **Kirim/Go**.
   Hasilnya: database `db_latihan` dengan tabel `users` dan 2 data contoh.
5. Jika password MySQL tidak kosong, ubah `$pass` pada `project/config/database.php`.
6. Buka di browser:
   - Latihan dasar: `http://localhost/Lab9Web/latihan/home.php`
   - Aplikasi CRUD: `http://localhost/Lab9Web/project/index.php`

## 4. Struktur Direktori

```
Lab9Web/
├── database.sql
├── screenshot/
├── latihan/
│   ├── pesan.php
│   ├── uji-include.php
│   ├── uji-require.php
│   ├── header.php
│   ├── footer.php
│   ├── home.php
│   ├── about.php
│   ├── profil.php
│   ├── kontak.php
│   ├── style.css
│   ├── helpers.php
│   ├── contoh-panggil.php
│   └── latihan-function.php
├── project/
|   ├── index.php          
|   ├── .htaccess         
|   ├── database.php       
|   ├── functions.php      
|   ├── header.php        
|   ├── footer.php         
|   ├── dashboard.php      
|   ├── 404.php            
|   ├── list.php           
|   ├── add.php            
|   ├── edit.php           
|   ├── delete.php         
|   ├── style.css
|   └── app.js
```

### Tanggung jawab tiap bagian

| Bagian | Fungsi |
|---|---|
| `index.php` | Titik masuk aplikasi dan router |
| `config/` | Konfigurasi dan koneksi database |
| `views/` | Komponen tampilan yang dipakai bersama |
| `helpers/` | Function umum (escape, validasi, format, flash, CSRF) |
| `modules/` | Fitur aplikasi, dikelompokkan per domain |
| `assets/` | File statis (CSS dan JavaScript) |

## 5. Daftar Rute

Akses dengan pola `index.php?page=<rute>`.

| Rute (`page`) | File | Keterangan |
|---|---|---|
| `dashboard` (default) | `views/dashboard.php` | Ringkasan data |
| `user/list` | `modules/user/list.php` | Daftar pengguna |
| `user/add` | `modules/user/add.php` | Tambah pengguna (POST) |
| `user/edit` | `modules/user/edit.php` | Ubah pengguna (POST) |
| `user/delete` | `modules/user/delete.php` | Hapus pengguna (hanya POST) |
| rute lain | `views/404.php` | Halaman tidak ditemukan (HTTP 404) |

Contoh:
- `http://localhost/Lab9Web/project/index.php?page=user/list`
- `http://localhost/Lab9Web/project/index.php?page=admin/rahasia` (menghasilkan 404)

## 6. Langkah Praktikum

### Langkah 1: Menguji include dan require
1. Membuat `pesan.php` yang mencetak teks sederhana.
2. Membuat `uji-include.php` dan `uji-require.php` untuk memanggil `pesan.php`.
3. Mengubah nama `pesan.php` sementara, lalu mengamati hasilnya.

| Konstruksi | Jika file tidak ditemukan |
|---|---|
| `include` | Muncul warning, program tetap lanjut |
| `require` | Muncul fatal error, program berhenti |

### Langkah 2: Template layout (Latihan 1)
1. Membuat `header.php` (HTML awal dan navigasi) dan `footer.php` (penutup halaman).
2. Membuat `home.php`, `about.php`, `profil.php`, dan `kontak.php`.
3. Setiap halaman memuat template dengan `require_once __DIR__ . '/header.php'` dan `footer.php`.
4. Menguji bahwa perubahan navigasi di `header.php` langsung berlaku di semua halaman.

### Langkah 3: Function dan helper (Latihan 2)
1. Membuat function tanpa parameter, dengan parameter, dengan `return`, serta type declaration dan nilai default.
2. Membuat `latihan/helpers.php`: `formatRupiah()`, `e()`, `hitungDiskon()`, `konversiCelciusKeFahrenheit()`, `tentukanStatusNilai()`, dan `hitungTotal()`.
3. Membuat `project/helpers/functions.php`: `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()`, `e()`, `url()`, `redirect()`, `is_active()`, flash message, dan CSRF.
4. Memakai function tersebut di minimal dua halaman (dashboard, daftar pengguna, form tambah dan ubah).

### Langkah 4: Menyusun struktur direktori
Membuat folder `config`, `views`, `helpers`, `modules/user`, dan `assets/css|js` sesuai struktur di bagian 4.

### Langkah 5: Router dengan whitelist (Latihan 3)
1. Membuat `index.php` sebagai titik masuk.
2. Mendefinisikan array `$routes` berisi rute yang diizinkan.
3. Membaca `$_GET['page']` dengan default `dashboard`.
4. Jika `page` bukan string atau tidak ada di whitelist, kirim `http_response_code(404)` dan tampilkan `views/404.php`.
5. Memuat `header.php`, file konten, lalu `footer.php`.
6. Input URL tidak pernah digabung langsung menjadi path file.

### Langkah 6: Integrasi dan refactoring CRUD (Latihan 4)
1. Koneksi database dipusatkan di `config/database.php` dan dimuat dengan `require_once`.
2. Header, navigasi, dan footer dipindahkan ke `views/`.
3. Halaman CRUD dikelompokkan di `modules/user/`.
4. Semua tautan dan form memakai pola `index.php?page=...` melalui function `url()`.
5. Tambah, ubah, dan hapus diproses lewat POST dengan token CSRF dan validasi di server.
6. Query memakai prepared statement (PDO).

### Langkah 7: URL rewrite (opsional)
1. Mengaktifkan `mod_rewrite` dan mengubah `AllowOverride` menjadi `All` pada konfigurasi Apache, lalu restart Apache.
2. Membuat `project/.htaccess` berisi aturan `RewriteCond` dan `RewriteRule`.
3. Menguji `http://localhost/Lab9Web/project/user/list`.

### Fitur tambahan (tantangan mandiri)
- Menu navigasi aktif memakai `is_active()`.
- Pesan sukses dan gagal memakai `set_flash()` dan `tampilkan_flash()`.
- Pesan flash hilang otomatis lewat `assets/js/app.js`.

## 7. Hasil Pengujian

### Struktur direktori
![Struktur direktori](screenshot/01-struktur-direktori.png)

### Latihan 1: Template
![Home](screenshot/02-template-home.png)
![Profil](screenshot/03-template-profil.png)
![Kontak](screenshot/04-template-kontak.png)

### Latihan 2: Function
![Function](screenshot/05-function-dashboard.png)

### Latihan 3: Routing
![Rute valid](screenshot/06-routing-valid.png)
![Halaman 404](screenshot/07-routing-404.png)

### Latihan 4: CRUD
![Daftar pengguna](screenshot/08-crud-list.png)
![Tambah](screenshot/09-crud-tambah.png)
![Ubah](screenshot/10-crud-ubah.png)
![Hapus](screenshot/11-crud-hapus.png)

## 8. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| `Failed opening required` | Path file salah, jadi dibentuk dengan `__DIR__` |
| `Cannot redeclare function` | File helper dimuat berulang, jadi memakai `require_once` |
| CSS tidak tampil saat URL berubah | Path aset memakai function `base_url()` |
| Redirect gagal ("headers already sent") | Menambahkan `ob_start()` di awal `index.php` |
| Koneksi database gagal | Memeriksa MySQL menyala, nama database `db_latihan`, dan password |
| URL rewrite menghasilkan 404 Apache | Mengaktifkan `mod_rewrite` dan `AllowOverride All` |
| [Kendala lain yang Anda alami] | [Cara Anda mengatasinya] |

## 9. Keamanan yang Diterapkan

- Whitelist rute, tidak ada `require` dari input URL.
- Escape output dengan `htmlspecialchars` (function `e()`).
- Prepared statement untuk semua query.
- Operasi hapus hanya lewat POST dengan token CSRF.
- Detail error database tidak ditampilkan ke pengguna.

## 10. Repository

`https://github.com/[username]/Lab9Web`

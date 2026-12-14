# LAB 10 WEB - PHP OOP DAN FRAMEWORK MODULAR
 
## Praktikum 10-11-12: PHP OOP dan Framework Modular
**Mata Kuliah:** Pemrograman Web
 
## 1. Identitas Mahasiswa
 
| Keterangan | Identitas |
|---|---|
| Nama | Chaya Aulia |
| NIM | 312510197 |
| Kelas | I251B |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Repository | https://github.com/caya9/Lab10Web |
 
---
 
## 2. Deskripsi Project
 
Project Lab10Web merupakan penerapan konsep **PHP OOP (Object-Oriented Programming)** yang dikembangkan menjadi **kerangka aplikasi modular**. Praktikum ini dimulai dari pengenalan class dan object, pembuatan class library (`Form` dan `Database`), hingga penyusunan aplikasi dengan front controller, routing, template, dan URL rewrite.
 
Pada project ini terdapat:
- Latihan class dan object: `Mobil`, `Mahasiswa`, dan `Produk`.
- Class library `Form` yang membuat form secara dinamis (text, password, textarea, select, radio, checkbox, dan date).
- Class library `Database` berbasis MySQLi dengan prepared statement.
- Aplikasi CRUD **Artikel** yang disusun secara modular.
- Routing whitelist melalui `index.php`, halaman 404, dan URL rewrite melalui `.htaccess`.
## 3. Tujuan Praktikum
 
1. Memahami konsep dasar OOP pada PHP serta hubungan class, object, property, method, constructor, dan visibility.
2. Membuat class dan object menggunakan operator `new` serta menerapkan method.
3. Membuat class library yang dapat digunakan kembali, khususnya Form dan Database.
4. Menggunakan Form untuk menghasilkan field text, password, textarea, select, radio, dan checkbox.
5. Mengelola koneksi dan operasi database melalui class Database.
6. Menyusun aplikasi dengan direktori class, module, template, dan konfigurasi.
7. Menerapkan front controller, routing, halaman 404, dan URL rewrite melalui `.htaccess`.
## 4. Perangkat yang Digunakan
 
- Visual Studio Code sebagai editor kode.
- XAMPP sebagai web server lokal.
- Apache (dengan `mod_rewrite`) untuk menjalankan aplikasi PHP.
- MySQL sebagai database.
- phpMyAdmin untuk mengelola database.
- Browser (Chrome / Edge).
- Git dan GitHub untuk menyimpan project.
## 5. Struktur Direktori Project
 
```text
Lab10_php_oop/
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── module/
│   └── artikel/
│       ├── _fields.php
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── Screenshoot-Langkah-langkah/
│
├── .htaccess
├── config.php
├── index.php
├── mobil.php
├── mahasiswa.php
├── produk.php
├── form_input.php
├── tambah_user.php
├── tes_koneksi.php
└── README.md
```
 
## 6. Penjelasan Struktur Direktori
 
| Folder/File | Fungsi |
|---|---|
| class/ | Menyimpan class library yang digunakan kembali. |
| Form.php | Class untuk membuat form dinamis dan menampilkannya. |
| Database.php | Class untuk koneksi dan operasi database (prepared statement). |
| module/ | Menyimpan halaman fitur yang dikelompokkan per modul. |
| module/artikel/ | Modul CRUD artikel: daftar, tambah, ubah, dan hapus. |
| _fields.php | Definisi form dan validasi yang dipakai bersama oleh tambah dan ubah. |
| template/ | Menyimpan komponen layout bersama. |
| header.php | Bagian kepala halaman. |
| sidebar.php | Menu navigasi. |
| footer.php | Bagian penutup halaman. |
| index.php | Front controller yang mengatur routing aplikasi. |
| config.php | Konfigurasi koneksi database. |
| .htaccess | Mengatur URL rewrite pada Apache. |
| mobil.php, mahasiswa.php, produk.php | Latihan class dan object. |
| form_input.php | Latihan penggunaan class Form. |
| tes_koneksi.php | Latihan pengujian class Database. |
| tambah_user.php | Integrasi class Form dan Database. |
 
## 7. Langkah-Langkah Praktikum
 
### Langkah 1. Menjalankan XAMPP
 
1. Membuka XAMPP Control Panel.
2. Menjalankan Apache.
3. Menjalankan MySQL.
4. Memastikan keduanya berstatus Running.
**Screenshot:**
 
![Menjalankan XAMPP](Screenshoot-Langkah-langkah/01_persiapan_browser_xampp_running.png)
 
### Langkah 2. Membuat Struktur Folder
 
Membuat folder `lab10_php_oop` pada `htdocs`, kemudian membuat direktori `class`, `module`, dan `template` beserta file-file pendukungnya.
 
**Screenshot:**
 
![Struktur Folder](Screenshoot-Langkah-langkah/02_persiapan_vscode_struktur_folder.png)
 
### Langkah 3. Class dan Object (Mobil)
 
Membuat class `Mobil` pada file `mobil.php` dengan tiga property `private` (`warna`, `merk`, `harga`), constructor dengan nilai default, method `gantiWarna()`, dan method `tampilkanInfo()`. Dua object dibuat dari class yang sama dengan data berbeda.
 
```php
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
```
 
Hasilnya, `$mobilA` dan `$mobilB` adalah dua object berbeda. Perubahan warna pada `$mobilA` menjadi Merah tidak mengubah `$mobilB`.
 
**Screenshot:**
 
![Kode Mobil](Screenshoot-Langkah-langkah/03_class_vscode_mobil_kode.png)
 
![Hasil Mobil](Screenshoot-Langkah-langkah/04_class_browser_mobil_hasil.png)
 
### Langkah 4. Latihan 1: Class Mahasiswa
 
Membuat class `Mahasiswa` dengan property `nim`, `nama`, dan `programStudi`, constructor, method `tampilkanData()`, dan `ubahProgramStudi()`. Tiga object dibuat dengan data berbeda, lalu program studi pada object kedua saja yang diubah untuk membuktikan bahwa object bersifat independen.
 
**Screenshot:**
 
![Kode Mahasiswa](Screenshoot-Langkah-langkah/05_latihan1_vscode_mahasiswa_kode.png)
 
![Hasil Mahasiswa](Screenshoot-Langkah-langkah/06_latihan1_browser_mahasiswa_hasil.png)
 
### Langkah 5. Class Library Form dan Latihan 2
 
Membuat class `Form` pada `class/Form.php`. Method `addField()` menerima nama, label, tipe, opsi, dan atribut tambahan. Tipe yang didukung: `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, dan `date`. Seluruh nilai yang dicetak di-escape dengan `htmlspecialchars()`.
 
Pengembangan pada **Latihan 2**:
1. Menambahkan field **tanggal lahir** dengan input `type="date"`.
2. Menambahkan atribut **required** pada definisi field.
3. Menambahkan **nilai default** untuk select (Islam) dan textarea.
4. Membuat halaman penerima POST di `form_input.php` yang menampilkan kembali data dengan escaping HTML.
5. Menguji setiap jenis input, termasuk checkbox yang mengirim beberapa nilai.
**Screenshot:**
 
![Kode Form bagian 1](Screenshoot-Langkah-langkah/07_form_vscode_form_class_bagian1.png)
 
![Kode Form bagian 2](Screenshoot-Langkah-langkah/08_form_vscode_form_class_bagian2.png)
 
![Kode form_input](Screenshoot-Langkah-langkah/09_form_vscode_form_input_kode.png)
 
![Form Kosong](Screenshoot-Langkah-langkah/10_form_browser_form_kosong.png)
 
![Hasil Submit Form](Screenshoot-Langkah-langkah/11_form_browser_form_hasil_submit.png)
 
### Langkah 6. Class Database dan Konfigurasi (Latihan 3)
 
Membuat database `latihan_oop` dengan tabel `users` dan `artikel`. Konfigurasi koneksi dipisahkan pada `config.php`, sedangkan class `Database` memakai MySQLi dan **prepared statement**.
 
```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
    "base_url" => "/lab10_php_oop"
];
```
 
Pengujian pada `tes_koneksi.php`: koneksi berhasil, insert data (termasuk nama bertanda kutip), membaca seluruh data, dan delete.
 
**Screenshot:**
 
![Struktur Tabel](Screenshoot-Langkah-langkah/12_database_db_struktur_tabel.png)
 
![Konfigurasi Database](Screenshoot-Langkah-langkah/13_database_vscode_config.png)
 
![Kode Database](Screenshoot-Langkah-langkah/14_database_vscode_database_class.png)
 
![Tes Koneksi](Screenshoot-Langkah-langkah/15_database_browser_tes_koneksi.png)
 
### Langkah 7. Integrasi Class Form dan Database
 
Halaman `tambah_user.php` memakai class `Form` untuk membangun form dan class `Database` untuk menyimpan data. Validasi: nama wajib diisi dan email harus valid (`filter_var`).
 
**Screenshot:**
 
![User Berhasil Disimpan](Screenshoot-Langkah-langkah/16_integrasi_browser_user_berhasil.png)
 
![Validasi Email](Screenshoot-Langkah-langkah/17_integrasi_browser_user_error.png)
 
![Data Users di phpMyAdmin](Screenshoot-Langkah-langkah/18_integrasi_db_users_data_baru.png)
 
### Langkah 8. Membuat Template
 
Membuat `header.php`, `sidebar.php`, dan `footer.php` pada folder `template/`. Template dipakai bersama oleh seluruh halaman modul sehingga tampilan konsisten.
 
**Screenshot:**
 
![Template](Screenshoot-Langkah-langkah/19_template_vscode_header_sidebar_footer.png)
 
### Langkah 9. Routing dan URL Rewrite
 
File `.htaccess` meneruskan URL yang bukan file atau folder asli ke `index.php`. File `index.php` bertindak sebagai front controller: membaca path, memecahnya menjadi modul dan halaman, lalu memeriksanya pada **whitelist route**. Route yang tidak terdaftar menghasilkan halaman **404**.
 
```apache
RewriteEngine On
RewriteBase /lab10_php_oop/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [QSA,L]
```
 
**Screenshot:**
 
![Kode .htaccess](Screenshoot-Langkah-langkah/20_routing_vscode_htaccess.png)
 
![Kode Router index.php](Screenshoot-Langkah-langkah/21_routing_vscode_index_router.png)
 
### Langkah 10. Modul Artikel
 
Membuat modul CRUD pada `module/artikel/`:
 
1. `index.php` untuk menampilkan daftar artikel.
2. `tambah.php` untuk menambah artikel.
3. `ubah.php` untuk mengubah artikel.
4. `hapus.php` untuk menghapus artikel (metode POST dengan token CSRF).
5. `_fields.php` berisi definisi form dan validasi yang dipakai bersama.
**Screenshot:**
 
![Kode tambah.php](Screenshoot-Langkah-langkah/22_modul_vscode_artikel_tambah_kode.png)
 
![Kode _fields.php](Screenshoot-Langkah-langkah/23_modul_vscode_artikel_fields_kode.png)
 
### Langkah 11. Pengujian CRUD dan Routing
 
**Daftar artikel dan form tambah**
 
![Daftar Artikel](Screenshoot-Langkah-langkah/24_uji_browser_artikel_index.png)
 
![Form Tambah](Screenshoot-Langkah-langkah/25_uji_browser_artikel_tambah_form.png)
 
**Validasi dan tambah berhasil**
 
![Validasi Field Wajib](Screenshoot-Langkah-langkah/26_uji_browser_artikel_validasi_error.png)
 
![Tambah Berhasil](Screenshoot-Langkah-langkah/27_uji_browser_artikel_tambah_berhasil.png)
 
**Ubah dan hapus**
 
![Form Ubah](Screenshoot-Langkah-langkah/28_uji_browser_artikel_ubah_form.png)
 
![Ubah Berhasil](Screenshoot-Langkah-langkah/29_uji_browser_artikel_ubah_berhasil.png)
 
![Hapus Berhasil](Screenshoot-Langkah-langkah/30_uji_browser_artikel_hapus_berhasil.png)
 
**Artikel tidak ditemukan dan data di database**
 
![Artikel Tidak Ditemukan](Screenshoot-Langkah-langkah/31_uji_browser_artikel_ubah_404.png)
 
![Data Artikel di phpMyAdmin](Screenshoot-Langkah-langkah/32_uji_db_artikel_setelah_crud.png)
 
### Langkah 12. Latihan Pengayaan
 
| Bagian | Pekerjaan | Status |
|---|---|---|
| A. Pengembangan class | Class `Produk` dengan property `kode`, `nama`, `harga`, `stok` (semua `private`), constructor, `ubahHarga()`, `tambahStok()`, dan `tampilkanInfo()` | Selesai |
| B. Form dinamis | Form artikel (judul, kategori, status, isi), validasi server-side, pesan error tanpa menghilangkan input | Selesai |
| C. Database | Method baca, insert, update, dan delete artikel dengan prepared statement, diuji dengan tanda kutip dan karakter khusus | Selesai |
| D. Routing dan template | Modul kategori dan menu kategori pada sidebar | Belum dikerjakan |
 
Pada class `Produk`, harga berubah dari Rp 450.000 menjadi Rp 425.000 dan stok dari 10 menjadi 15, hanya lewat method karena property bersifat `private`.
 
**Screenshot:**
 
![Kode Produk](Screenshoot-Langkah-langkah/33_pengayaan_vscode_produk_kode.png)
 
![Hasil Produk](Screenshoot-Langkah-langkah/34_pengayaan_browser_produk_hasil.png)
 
## 8. Cara Menjalankan Project
 
1. Pastikan XAMPP sudah terinstal.
2. Jalankan **Apache** dan **MySQL**.
3. Salin folder project ke `C:\xampp\htdocs\lab10_php_oop\`.
4. Aktifkan `mod_rewrite` pada `httpd.conf` (`LoadModule rewrite_module modules/mod_rewrite.so`) dan ubah `AllowOverride None` menjadi `AllowOverride All` pada `<Directory "C:/xampp/htdocs">`, lalu restart Apache.
5. Buka `http://localhost/phpmyadmin`, tab **SQL**, lalu jalankan:
```sql
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;
 
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);
 
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
 
INSERT INTO artikel (judul, kategori, status, isi) VALUES
('Pengenalan PHP OOP', 'Teknologi', 'publish', 'Class adalah cetak biru dari object.'),
('Belajar Routing', 'Pendidikan', 'draft', 'Routing menentukan halaman berdasarkan URL.');
```
 
6. Pastikan `config.php` sesuai (`db_name` = `latihan_oop`, `base_url` = `/lab10_php_oop`).
7. Buka `http://localhost/lab10_php_oop/artikel/index`.
## 9. Daftar Routing Aplikasi
 
| Halaman | URL |
|---|---|
| Daftar Artikel | /lab10_php_oop/artikel/index |
| Tambah Artikel | /lab10_php_oop/artikel/tambah |
| Ubah Artikel | /lab10_php_oop/artikel/ubah?id=N |
| Hapus Artikel | /lab10_php_oop/artikel/hapus (POST) |
| Halaman 404 | /lab10_php_oop/admin/rahasia |
 
Halaman latihan (tanpa routing): `mobil.php`, `mahasiswa.php`, `produk.php`, `form_input.php`, `tes_koneksi.php`, `tambah_user.php`.
 
## 10. Alur Kerja Aplikasi
 
```text
Browser
   │  Request: /artikel/tambah
   ▼
Apache + .htaccess
   ▼
index.php (Front Controller / Router)
   ├─► Memuat class library (Form, Database)
   ├─► Memilih route artikel/tambah (whitelist)
   ├─► template/header.php (+ sidebar.php)
   ├─► module/artikel/tambah.php
   │      ├─► Form.php
   │      └─► Database.php
   └─► template/footer.php
   ▼
Response HTML ke Browser
```
 
## 11. Pengujian Aplikasi
 
| No. | Fitur | Hasil Pengujian |
|---|---|---|
| 1 | Class Mobil | Dua object independen, perubahan warna hanya pada `$mobilA`. |
| 2 | Class Mahasiswa | Perubahan program studi hanya pada object kedua. |
| 3 | Class Form | Seluruh jenis input tampil, checkbox mengirim banyak nilai. |
| 4 | Koneksi Database | Koneksi, insert, baca, dan delete berhasil. |
| 5 | Integrasi Form + Database | Data tersimpan, email tidak valid ditolak. |
| 6 | Daftar Artikel | Data ditampilkan dalam tabel. |
| 7 | Tambah Artikel | Data berhasil ditambahkan. |
| 8 | Validasi | Field wajib kosong ditolak. |
| 9 | Ubah Artikel | Data berhasil diperbarui. |
| 10 | Hapus Artikel | Data berhasil dihapus. |
| 11 | Artikel tidak ada | Menampilkan 404 - Artikel tidak ditemukan. |
| 12 | Route tidak terdaftar | Menampilkan 404 - Modul atau halaman tidak ditemukan. |
| 13 | URL Rewrite | URL `/artikel/index` terbaca tanpa `index.php`. |
 
## 12. Jawaban Latihan dan Pertanyaan Pemahaman
 
### Latihan 3 nomor 6: Mengapa input tidak boleh langsung digabungkan ke string SQL?
 
Karena pengguna dapat menyisipkan perintah SQL melalui input, misalnya `' OR '1'='1` atau `'; DROP TABLE users; --`. Serangan ini disebut **SQL injection** dan dapat membaca, mengubah, atau menghapus data. Dengan prepared statement, struktur query dan data dikirim terpisah sehingga input selalu diperlakukan sebagai nilai, bukan perintah SQL.
 
### Pertanyaan Pemahaman
 
1. **Perbedaan class dan object.** Class adalah cetak biru, misalnya `Mobil`. Object adalah hasil instansiasinya, misalnya `$mobilA = new Mobil()`. Satu class dapat menghasilkan banyak object dengan data berbeda.
2. **Fungsi constructor.** `__construct()` mengisi nilai awal property. Method ini dijalankan otomatis saat object dibuat dengan `new`.
3. **Perbedaan public, private, dan protected.** `public` dapat diakses dari mana saja. `private` hanya dari class yang mendeklarasikannya. `protected` dari class itu sendiri dan class turunannya.
4. **Fungsi `$this`.** Referensi ke object yang sedang menjalankan method, untuk mengakses property dan method miliknya sendiri, misalnya `$this->warna`.
5. **Mengapa class library tidak langsung menghasilkan halaman.** File class hanya berisi deklarasi dan tidak mencetak output. Halaman baru terbentuk ketika file lain memuat class tersebut lalu memakai object-nya.
6. **Alur penggunaan class Form.** `require_once` Form.php, buat object `new Form(action, label)`, tambahkan field dengan `addField()`, lalu tampilkan dengan `displayForm()`.
7. **Tanggung jawab class Database.** Mengelola koneksi dan operasi data (select, insert, update, delete) sehingga halaman lain tidak menulis kode koneksi dan SQL sendiri.
8. **Mengapa konfigurasi dipisahkan dari class Database.** Agar pengaturan mudah diubah untuk tiap lingkungan (lokal atau produksi) tanpa mengedit class, dan kredensial tidak tersebar di banyak file.
9. **Perbedaan module dan template.** Module berisi halaman dan logika fitur (misalnya artikel). Template berisi layout bersama (header, sidebar, footer) yang membungkus konten module.
10. **Fungsi index.php sebagai front controller.** Menjadi pintu masuk tunggal: memuat class, membaca URL, memilih route, lalu merakit template dan konten module.
11. **Cara .htaccess meneruskan URL ke index.php.** Dengan `mod_rewrite`: jika request bukan file (`!-f`) dan bukan folder (`!-d`) yang ada, URL diarahkan ke `index.php/<path>` sehingga path terbaca lewat `PATH_INFO`.
12. **Mengapa router perlu whitelist.** Agar hanya route terdaftar yang dapat dijalankan. Tanpa whitelist, input URL dapat dipakai membentuk path file sembarang dan memanggil file yang tidak direncanakan.
13. **Risiko SQL injection dan peran prepared statement.** SQL injection menyisipkan perintah SQL lewat input. Prepared statement memisahkan query dari data sehingga input tidak dapat mengubah struktur query.
14. **Alur request browser hingga konten module tampil.** Browser mengirim request, Apache menerapkan rewrite ke `index.php`, `index.php` membaca path dan memeriksa whitelist, memuat `header.php`, menjalankan file module (yang memakai Form dan Database), memuat `footer.php`, lalu HTML dikirim ke browser.
## 13. Kendala dan Cara Mengatasinya
 
1. **Parse error: unexpected token "public" pada Database.php**
   Penyebab: Method tambahan tertempel setelah kurung `}` penutup class.
   Solusi: Memindahkan seluruh method ke dalam class sehingga hanya ada satu `}` penutup di baris paling akhir.
2. **Halaman 404 berhias header biru pada route baru**
   Penyebab: Route belum terdaftar pada whitelist `$routes`, atau file modulnya belum dibuat.
   Solusi: Mendaftarkan route di `index.php` dan memastikan file modul tersedia.
3. **Headers already sent saat redirect**
   Penyebab: Output HTML terkirim sebelum `header()`.
   Solusi: Memanggil `ob_start()` di awal `index.php`.
4. **Not Found dari Apache pada URL tanpa index.php**
   Penyebab: `mod_rewrite` atau `AllowOverride` belum aktif.
   Solusi: Mengaktifkan `mod_rewrite`, mengubah `AllowOverride` menjadi `All`, menyesuaikan `RewriteBase`, lalu restart Apache.
5. **Class not found / Cannot redeclare class**
   Penyebab: File class belum dimuat, path salah, atau dimuat berulang.
   Solusi: Menggunakan `require_once __DIR__ . '/class/...'`.
## 14. Keamanan yang Diterapkan
 
- **Prepared statement** pada operasi database untuk mencegah SQL injection.
- **Escaping HTML** (`htmlspecialchars`) pada nilai yang dicetak untuk mencegah XSS.
- **Whitelist route** pada router.
- **Metode POST dan token CSRF** pada operasi hapus.
- **Pesan error generik** ke pengguna, detail dicatat lewat `error_log`.
## 15. Kesimpulan
 
Berdasarkan praktikum yang telah dilakukan, dapat disimpulkan bahwa OOP membuat kode PHP lebih terorganisasi, mudah digunakan kembali, dan mudah dikembangkan. Class `Form` dan `Database` berhasil dibuat sebagai class library yang dipakai pada beberapa halaman.
 
Dengan struktur modular yang terdiri dari front controller, routing whitelist, template bersama, dan URL rewrite, alur request menjadi jelas dan halaman yang tidak terdaftar ditangani dengan 404. Penggunaan prepared statement dan escaping HTML juga meningkatkan keamanan aplikasi.
 
Melalui praktikum ini, mahasiswa dapat memahami penerapan PHP OOP dan framework modular dalam pengembangan aplikasi web yang lebih terstruktur.
 
---
 
**Praktikum 10 - Pemrograman Web**
**Universitas Pelita Bangsa**
 
---
 
# Praktikum 12: Integrasi API REST, JSON, dan Fetch (AJAX)
 
**Nama:** Chaya Aulia · **NIM:** 312510197 · **Kelas:** I251B
**Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
 
## Pendahuluan
Praktikum 12 melanjutkan project Lab10Web (Praktikum 10: PHP OOP modular, Praktikum 11: autentikasi dan session) dengan **REST API** artikel berformat **JSON** dan halaman yang memakai **Fetch API (AJAX)**, sehingga data dapat dibaca, ditambah, diubah, dan dihapus tanpa memuat ulang halaman.
 
## Tujuan Praktikum
1. Memahami API, REST, endpoint, request, response, dan JSON.
2. Menggunakan HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membuat endpoint JSON dengan status HTTP yang sesuai.
4. Mengambil dan mengirim data dengan Fetch tanpa reload.
5. Menerapkan validasi, autentikasi, otorisasi, dan perlindungan CSRF.
 
## Struktur Direktori (bagian Praktikum 12)
```
lab10_php_oop/
├── api/artikel.php              (baru: REST API)
├── assets/js/artikel-api.js     (baru: Fetch)
├── module/artikel/api-demo.php  (baru: halaman demo)
├── class/Database.php           (diperbarui: method untuk API)
├── template/sidebar.php         (diperbarui: menu Demo API)
├── index.php                    (diperbarui: route artikel/api-demo)
└── screenshoot-praktikum-12/
```
 
## Langkah-Langkah Praktikum
### Langkah 1. Menjalankan XAMPP
Apache dan MySQL dijalankan melalui XAMPP Control Panel.
![Apache dan MySQL berstatus Running](screenshoot-praktikum-12/01_persiapan_browser_xampp_running.png.png)
 
### Langkah 2. Membuat Folder api dan assets
Folder `api/` dan `assets/js/` ditambahkan pada project yang sama tanpa menghapus fitur lama.
![Struktur folder api dan assets](screenshoot-praktikum-12/02_vscode_struktur_folder_api_assets.png.png)
 
### Langkah 3. Method Database untuk API
Properti koneksi tetap tertutup (enkapsulasi), sehingga ditambahkan method `getAllArtikelDetail()`, `lastInsertId()`, dan `deleteArtikelAffected()`.
![Method tambahan pada Database.php](screenshoot-praktikum-12/03_vscode_database_method_api.png.png)
 
![Data awal tabel artikel](screenshoot-praktikum-12/04_phpmyadmin_data_artikel_awal.png.png)
 
### Langkah 4. Membuat Endpoint API
`api/artikel.php` mengirim JSON murni tanpa template HTML. Fungsi bantu `kirimJson()` dan `kirimError()` membuat format respons seragam.
![Fungsi bantu pada api/artikel.php](screenshoot-praktikum-12/05_vscode_api_artikel_helper.png.png)
 
![Penanganan method GET](screenshoot-praktikum-12/06_vscode_api_artikel_get.png.png)
 
### Langkah 5. Menguji Endpoint GET
![JSON daftar artikel](screenshoot-praktikum-12/07_browser_json_get_daftar.png.png)
 
![JSON satu artikel berdasarkan id](screenshoot-praktikum-12/08_browser_json_get_satu_id.png.png)
 
### Langkah 6. Halaman Demo dan Fetch
`api-demo.php` berisi daftar dan form, sedangkan `artikel-api.js` menangani request. Data ditampilkan dengan `textContent` agar aman dari XSS. Route `artikel/api-demo` didaftarkan pada whitelist.
![Kode module/artikel/api-demo.php](screenshoot-praktikum-12/09_vscode_artikel_api_demo_php.png.png)
 
![Kode assets/js/artikel-api.js](screenshoot-praktikum-12/10_vscode_artikel_api_js_fetch.png.png)
 
![Menu Demo API pada sidebar](screenshoot-praktikum-12/11_vscode_index_route_sidebar.png.png)
 
![Daftar artikel diambil dengan Fetch](screenshoot-praktikum-12/12_browser_api_demo_daftar.png.png)
 
### Langkah 7. Empty State dan Error State
![Empty state: belum ada artikel](screenshoot-praktikum-12/13_browser_api_demo_empty_state.png.png)
 
![Error state saat jaringan terputus](screenshoot-praktikum-12/14_browser_api_demo_error_state.png.png)
 
### Langkah 8. Uji Penolakan Request
POST tanpa login ditolak dengan **401** berupa JSON, sedangkan judul dan isi kosong ditolak dengan **400**.
![Console: POST tanpa login ditolak 401](screenshoot-praktikum-12/16_browser_api_demo_post_tanpa_login_401.png.png)
 
![Network: respons JSON 401](screenshoot-praktikum-12/17_devtools_network_post_401.png.png)
 
![Console: validasi judul dan isi, status 400](screenshoot-praktikum-12/18_devtools_console_post_400_validasi.png.png)
 
### Langkah 9. POST Data Valid
![Artikel berhasil ditambahkan tanpa reload](screenshoot-praktikum-12/19_browser_api_demo_post_berhasil.png.png)
 
![Network: request payload POST](screenshoot-praktikum-12/20_devtools_network_post_201_payload.png.png)
 
![Network: response POST](screenshoot-praktikum-12/21_devtools_network_post_201_response.png.png)
 
![Data tersimpan di phpMyAdmin](screenshoot-praktikum-12/22_phpmyadmin_data_tersimpan.png.png)
 
![Karakter HTML tampil sebagai teks, tidak dijalankan](screenshoot-praktikum-12/23_browser_api_demo_html_sebagai_teks.png.png)
 
### Langkah 10. Pengayaan PUT, PATCH, dan DELETE
PUT mengganti seluruh data, PATCH mengubah sebagian, dan DELETE khusus role admin.
![Kode PUT, PATCH, dan DELETE](screenshoot-praktikum-12/24_vscode_api_put_patch_delete.png.png)
 
![Artikel berhasil diperbarui, request berstatus 200](screenshoot-praktikum-12/25_browser_api_demo_mode_ubah.png.png)
 
![Network: request PUT 200 OK](screenshoot-praktikum-12/26_devtools_network_put_200.png.png)
 
![Pesan artikel berhasil dihapus](screenshoot-praktikum-12/15_devtools_console_post_400_validasi.png.png)
 
 
## Dokumentasi API
URL dasar: `http://localhost/lab10_php_oop/api/artikel.php`
 
| Method | URL | Akses | Sukses |
|---|---|---|---|
| GET | artikel.php | Publik | 200 |
| GET | artikel.php?id=N | Publik | 200 |
| POST | artikel.php | Login + CSRF | 201 |
| PUT | artikel.php?id=N | Login + CSRF | 200 |
| PATCH | artikel.php?id=N | Login + CSRF | 200 |
| DELETE | artikel.php?id=N | Admin + CSRF | 200 |
 
Autentikasi memakai cookie session. Request selain GET wajib mengirim header `X-CSRF-Token` yang tersedia di halaman demo.
 
Contoh request POST:
```
Content-Type: application/json
X-CSRF-Token: <token>
 
{"judul":"Belajar API","kategori":"Teknologi","status":"publish","isi":"REST API memakai JSON dan HTTP method."}
```
Contoh respons sukses (201) dan gagal (401):
```
{"success":true,"message":"Artikel berhasil ditambahkan","id":8}
{"success":false,"message":"Silakan login terlebih dahulu"}
```
 
## Cara Menjalankan
1. Salin project ke `C:\xampp\htdocs\lab10_php_oop\`, lalu jalankan Apache (mod_rewrite aktif) dan MySQL.
2. Siapkan database `latihan_oop` (lihat Praktikum 10). Untuk kolom autentikasi Praktikum 11, jalankan sekali:
```sql
ALTER TABLE users
  ADD password_hash VARCHAR(255) NOT NULL,
  ADD role VARCHAR(20) NOT NULL DEFAULT 'user';
```
3. Sesuaikan `base_url` pada `config.php`.
4. Buka `http://localhost/lab10_php_oop/artikel/api-demo`. Login dahulu untuk menambah atau mengubah data; menghapus memerlukan akun admin.
 
## Pengujian
| No | Skenario | Hasil | Bukti |
|---|---|---|---|
| 1 | GET artikel | 200, JSON daftar | Screenshot |
| 2 | GET saat tabel kosong | Halaman menampilkan “Belum ada artikel.” | Screenshot |
| 3 | POST tanpa judul/isi | 400, pesan validasi | Screenshot |
| 4 | POST tanpa login | 401 JSON, bukan redirect | Screenshot |
| 5 | POST valid | Data tersimpan (kode 201) | Screenshot |
| 6 | Method tidak didukung | 405 | Uji tambahan |
| 7 | Database tidak tersedia | 500, pesan umum | Uji tambahan |
| 8 | Jaringan gagal | Pesan error di halaman | Screenshot |
| 9 | Data berisi HTML | Tampil sebagai teks | Screenshot |
| 10 | PATCH sebagian data | 200 | Uji tambahan |
| 11 | DELETE oleh role user | 403 | Uji tambahan |
 
Uji tambahan dijalankan terpisah dengan cURL memakai server PHP bawaan dan MariaDB, bukan XAMPP.

 
## Keamanan yang Diterapkan
- Validasi input di server dan prepared statement pada query.
- Autentikasi (401), otorisasi role admin untuk DELETE (403), dan token CSRF.
- Detail exception hanya dicatat di log; client menerima pesan umum.
- Data ditampilkan dengan `textContent`; respons tidak memuat data sensitif.
- Pada server publik aplikasi wajib memakai HTTPS.
 
## Kendala dan Langkah Debugging
| Kendala | Cara memeriksa dan mengatasi |
|---|---|
| Warning PHP dapat merusak format JSON | `display_errors` dimatikan di endpoint; detail dicatat lewat `error_log`. |
| Fetch menerima redirect HTML, bukan JSON | Endpoint tidak memakai `Auth::requireLogin()`, tetapi membalas JSON 401. |
| Penyebab request gagal tidak terlihat | Periksa tab Network (status, payload, response) dan Console. |
 
## Kesimpulan
Praktikum 12 berhasil menambahkan REST API artikel dan halaman demo berbasis Fetch pada project yang sama. Data dapat diproses tanpa reload, dengan status HTTP yang sesuai serta perlindungan autentikasi, otorisasi, validasi, dan CSRF.
 

# Lab10Web - PHP OOP dan Framework Modular

**Nama:** Naifah Alya Kamilah

**NIM:** 312510193

**Kelas:** I251B

**Mata Kuliah:** Pemrograman Web (Praktikum 10)

## Deskripsi Project

Aplikasi PHP berbasis OOP dengan struktur modular. Project berisi dua class library (`Form` dan `Database`), front controller `index.php` dengan routing whitelist dan URL bersih lewat `.htaccess`, template bersama (header, sidebar, footer), dan empat modul: **artikel** (CRUD utama modul), **barang** (CRUD dari Praktikum 8 dan 9), **kategori**, dan **user**.

## Tujuan Praktikum

1. Memahami konsep dasar OOP pada PHP: class, object, property, method, constructor, dan visibility.
2. Membuat class dan object menggunakan operator `new` serta menerapkan method.
3. Membuat class library yang dapat dipakai ulang, yaitu `Form` dan `Database`.
4. Menggunakan `Form` untuk menghasilkan field text, password, textarea, select, radio, dan checkbox.
5. Mengelola koneksi dan operasi database melalui class `Database`.
6. Menyusun aplikasi dengan direktori `class`, `module`, `template`, dan konfigurasi.
7. Menerapkan front controller, routing whitelist, halaman 404, dan URL rewrite melalui `.htaccess`.

## Hubungan dengan Praktikum Sebelumnya

Praktikum 10 melanjutkan aplikasi data barang dari tiga pertemuan sebelumnya. Sesuai instruksi tugas, CRUD dari Praktikum 9 (`lab9_php_modular`, repository Lab9Web) dipindahkan ke struktur baru sebagai `module/barang/`.

| Praktikum | Yang sudah dikerjakan | Dipakai pada Praktikum 10 |
|---|---|---|
| 7: PHP server-side | Form GET/POST, validasi di server, `htmlspecialchars()`, function | Validasi server dan escaping output pada semua form, `terima.php`, helper `e()` |
| 8: CRUD dengan MySQLi | Tabel `data_barang`, tambah/tampil/ubah/hapus, upload gambar | Tabel dan operasi CRUD yang sama, kini lewat class `Database` |
| 9: PHP modular | Template header/footer, helpers, router `index.php?page=...` dengan whitelist, `.htaccess`, flash message, CSRF | Template, helpers (`functions.php`), whitelist, flash message, CSRF, dan hapus via POST dibawa ke struktur baru |

| Praktikum 9 | Praktikum 10 | Alasan |
|---|---|---|
| `config/database.php` membuat variabel `$conn` (prosedural) | `config.php` hanya berisi konfigurasi, koneksi dikelola class `Database` | Koneksi dan query dibungkus dalam satu class yang dapat dipakai ulang |
| Query ditulis langsung di tiap modul | `$db->get()`, `$db->first()`, `$db->execute()` | Kode modul lebih pendek, prepared statement terpusat |
| Form HTML ditulis manual di `add.php` dan `edit.php` | Class `Form` (`buatFormBarang()`) | Form tambah dan ubah memakai satu definisi |
| `views/` (header, footer) | `template/` (header, sidebar, footer) | Mengikuti struktur modul, ditambah sidebar |
| `modules/barang/` (`list`, `add`, `edit`, `delete`) | `module/barang/` (`index`, `tambah`, `ubah`, `hapus`) | Penamaan halaman mengikuti modul |
| URL `index.php?page=barang/list` lewat `$_GET['page']` | URL bersih `/barang/index` lewat `PATH_INFO` | Router berbasis path |
| Dashboard, profil, kontak | Tidak dibawa | Praktikum 10 berfokus pada class library dan modul |

Yang tidak berubah: aturan validasi barang, validasi dan penyimpanan gambar, hapus hanya lewat POST dengan token CSRF, dan pola whitelist route.

## Kebutuhan Perangkat

- XAMPP (Apache dan MySQL/MariaDB), **PHP 8.0 atau lebih baru** (dirancang untuk PHP 8.x; belum diuji di versi lain)
- Modul Apache `mod_rewrite` aktif dan `AllowOverride All` (bawaan XAMPP)
- Visual Studio Code dan browser

## Instalasi

1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Letakkan folder proyek ini di `C:\xampp\htdocs\` dengan nama **`lab10_php_oop`** (sesuai `RewriteBase` pada `.htaccess`).
3. Pastikan `mod_rewrite` aktif (baris `LoadModule rewrite_module` di `httpd.conf` tidak diawali `#`), lalu restart Apache bila diubah.
4. Buka `http://localhost/lab10_php_oop/`.

Jika folder diberi nama lain, ubah `RewriteBase /lab10_php_oop/` di `.htaccess`.

## Konfigurasi Database

1. Buka `http://localhost/phpmyadmin`, tab **SQL**, lalu jalankan isi `sql/setup.sql`. Berkas ini membuat database `latihan_oop` beserta tabel `users`, `artikel`, `kategori`, dan `data_barang`.
2. Data barang lama dari Praktikum 8 dan 9 (database `latihan1`) dapat disalin dengan membuka tanda komentar pada bagian *OPSIONAL* di `sql/setup.sql`.
3. Sesuaikan `config.php` bila perlu. Bawaan: host `localhost`, user `root`, password kosong, database `latihan_oop`.
4. Folder `gambar` sudah berisi gambar dari Praktikum 9 sehingga gambar data barang lama tampil.

## Struktur Folder

```
lab10_php_oop/
├── .htaccess               # URL rewrite ke index.php (PATH_INFO)
├── config.php              # Konfigurasi koneksi database
├── index.php               # Front controller dan router (whitelist)
├── mobil.php               # Praktik 2.2: class Mobil
├── mahasiswa.php           # Latihan 1: class Mahasiswa
├── produk.php              # Pengayaan A: class Produk
├── form_input.php          # Bagian 4 dan Latihan 2: penggunaan class Form
├── terima.php              # Latihan 2: penerima POST
├── test_koneksi.php        # Bagian 5.3: uji koneksi
├── latihan_db.php          # Latihan 3: insert, baca, delete user
├── tambah_user.php         # Bagian 6: integrasi Form + Database
├── class/
│   ├── Form.php            # Class library form dinamis
│   └── Database.php        # Class library koneksi dan operasi database (MySQLi)
├── helpers/functions.php   # e(), url(), flash message, CSRF, upload, validasi
├── module/
│   ├── artikel/            # CRUD artikel (index, tambah, ubah, hapus)
│   ├── barang/             # CRUD barang (index, tambah, ubah, hapus)
│   ├── kategori/           # index, tambah, ubah
│   └── user/               # index, tambah, hapus
├── template/               # header.php, sidebar.php, footer.php
├── assets/css/style.css    # Gaya tampilan
├── gambar/                 # Gambar hasil upload
├── sql/setup.sql           # Skema database
└── screenshots/            # Screenshot hasil praktikum
```

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Gerbang utama dan pengelola routing |
| `config.php` | Konfigurasi koneksi database |
| `class/` | Class library yang dipakai ulang |
| `module/` | Fitur dikelompokkan per modul |
| `template/` | Komponen layout bersama |
| `.htaccess` | Aturan URL rewrite pada Apache |

## Daftar Route

URL berbentuk `/lab10_php_oop/<modul>/<halaman>`. Hanya route pada tabel ini yang dimuat (whitelist). Alamat dasar tanpa path membuka `artikel/index`.

| Route | File | Keterangan |
|---|---|---|
| `artikel/index` (default) | `module/artikel/index.php` | Daftar artikel |
| `artikel/tambah` | `module/artikel/tambah.php` | Tambah artikel |
| `artikel/ubah?id=N` | `module/artikel/ubah.php` | Ubah artikel |
| `artikel/hapus` | `module/artikel/hapus.php` | Hapus artikel (POST + CSRF) |
| `barang/index`, `barang/tambah`, `barang/ubah?id=N`, `barang/hapus` | `module/barang/` | CRUD barang |
| `kategori/index`, `kategori/tambah`, `kategori/ubah?id=N` | `module/kategori/` | Data kategori |
| `user/index`, `user/tambah`, `user/hapus` | `module/user/` | Data user |
| route lain | pesan 404 | Status HTTP 404 |

## Langkah Pengujian

1. Buka `http://localhost/lab10_php_oop/mobil.php`, `mahasiswa.php`, `produk.php`: object dan perubahan property tampil.
2. Buka `form_input.php`, isi semua field (centang lebih dari satu hobi), kirim. `terima.php` menampilkan data dengan escaping.
3. Buka `test_koneksi.php`: harus tampil "Koneksi database berhasil." Lalu buka `latihan_db.php` (insert, baca, delete).
4. Buka `tambah_user.php`: uji email tidak valid, email ganda, dan data valid.
5. Buka `/artikel/index`: daftar dan layout tampil. Tambah artikel (uji judul kosong dan judul berisi tanda kutip seperti `Belajar "PHP" & 'OOP'`), ubah, lalu hapus.
6. Ulangi tambah, ubah, hapus pada `/barang/index`, dan tambah/ubah pada `/kategori/index`.
7. Buka `/admin/rahasia` dan `/artikel/index/x`: harus tampil 404.
8. Buka `/barang/hapus` lewat address bar: data tidak terhapus, muncul pesan gagal.

## Hasil Praktikum

### 1. Class dan object (praktik 2.2 dan Latihan 1)

`mobil.php`: class `Mobil` dengan property `private`, constructor bernilai bawaan, `gantiWarna()`, dan `tampilkanInfo()`. Dua object dibuat dari class yang sama; mengubah warna `$mobilA` tidak mengubah `$mobilB`.

![Class Mobil](screenshots/01_class_mobil.png)

`mahasiswa.php`: class `Mahasiswa` dengan property `nim`, `nama`, `programStudi`, constructor, `tampilkanData()`, dan `ubahProgramStudi()`. Tiga object dibuat, hanya object kedua yang diubah, dan data object lain tetap.

![Latihan Mahasiswa](screenshots/02_latihan_mahasiswa.png)

### 2. Class Form (bagian 4 dan Latihan 2)

`class/Form.php`. Alurnya: `new Form(action, teks tombol)`, `addField(name, label, type, options, extra)` untuk tiap input, lalu `displayForm()`. Tipe yang didukung: text, textarea, select, radio, checkbox, password, ditambah date, number, email, file, dan hidden.

Pengembangan (Latihan 2): field **tanggal lahir** bertipe `date`; atribut **required** lewat `["required" => true]`; **nilai default** untuk select dan textarea lewat `["value" => ...]`; halaman penerima POST (`terima.php`) memvalidasi data dan menampilkannya dengan `htmlspecialchars()`; checkbox mengirim beberapa nilai sebagai array. Tipe yang tidak dikenal dijadikan text.

![Kode Form](screenshots/03_class_form_kode.png)

![Form input](screenshots/04_form_hasil.png)

![Data diterima](screenshots/04b_form_terima.png)

### 3. Class Database (bagian 5 dan Latihan 3)

`class/Database.php` membaca `config.php`, membuka koneksi MySQLi, mengatur charset `utf8mb4`, dan melempar `RuntimeException` bila gagal (detail error hanya ke log).

| Method | Keterangan |
|---|---|
| `query($sql)` | Query tanpa parameter |
| `get()`, `first()` | SELECT dengan prepared statement |
| `execute()` | INSERT/UPDATE/DELETE dengan prepared statement |
| `getAllUsers()`, `insertUser()`, `deleteUser()` | Operasi tabel `users` (Latihan 3) |
| `getAllArtikel()`, `getArtikel()`, `insertArtikel()`, `updateArtikel()`, `deleteArtikel()` | Operasi tabel `artikel` (Pengayaan C) |
| `close()` | Menutup koneksi |

![Tabel database](screenshots/05_database_tabel.png)

![Koneksi database](screenshots/06_database_koneksi.png)

`latihan_db.php` menyimpan user berisi tanda kutip (`Siti O'Brien`), membaca semua user, menghapusnya, lalu membaca lagi.

![Latihan 3](screenshots/07_database_latihan3.png)

**Mengapa input tidak boleh digabung langsung ke string SQL?** Input dapat mengubah struktur query (SQL injection). Misalnya `DELETE FROM users WHERE id = 1 OR 1=1` menghapus semua data. Prepared statement mengirim struktur query dan nilai secara terpisah, sehingga nilai selalu diperlakukan sebagai data.

### 4. Integrasi Form dan Database (bagian 6)

`tambah_user.php` membangun form dengan class `Form`, memvalidasi input (nama wajib, email valid, email belum terdaftar), lalu menyimpan lewat `Database::insertUser()`.

![Integrasi Form dan Database](screenshots/08_integrasi_form_database.png)

### 5. Struktur direktori, template, dan routing

![Struktur direktori](screenshots/09_struktur_direktori.png)

`template/header.php`, `sidebar.php`, dan `footer.php` dipakai bersama oleh semua modul. Header memuat sidebar dengan `include`, `<main>` dibuka di header dan ditutup di footer.

![Template](screenshots/10_template.png)

`.htaccess` meneruskan permintaan yang bukan file atau folder fisik ke `index.php/<path>`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /lab10_php_oop/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

`index.php` adalah front controller: memuat class library dan helper, membuat object `Database` yang dipakai bersama, membaca `PATH_INFO` (bawaan `artikel/index`), memecahnya menjadi modul dan halaman, lalu mencocokkannya dengan array `$routes` (whitelist). Path lebih dari dua segmen ditolak. Jika cocok, header, modul, dan footer dimuat; jika tidak, status 404 dikirim. Input URL tidak pernah dipakai langsung sebagai path file.

![Route daftar artikel](screenshots/11_routing_index.png)

![Route tambah artikel](screenshots/12_routing_tambah.png)

![Halaman 404](screenshots/13_routing_404.png)

### 6. Tugas integrasi utama: CRUD

Modul **artikel** memakai class `Form` (judul, kategori, status, tag, isi), validasi server dengan pesan per field tanpa menghilangkan isian, dan class `Database` dengan prepared statement. Modul **barang** memindahkan CRUD Praktikum 9 ke struktur ini, termasuk upload gambar. Hapus hanya diproses lewat POST dengan token CSRF.

| Operasi (artikel) | Screenshot |
|---|---|
| Read | ![Daftar](screenshots/14_crud_daftar.png) |
| Create | ![Tambah](screenshots/15_crud_tambah.png) |
| Update | ![Ubah](screenshots/16_crud_ubah.png) |
| Delete | ![Hapus](screenshots/17_crud_hapus.png) |

| Modul lain | Screenshot |
|---|---|
| Barang (daftar) | ![Barang](screenshots/19_barang_daftar.png) |
| Barang (tambah, error validasi) | ![Barang error](screenshots/20_barang_tambah_error.png) |
| Kategori (daftar) | ![Kategori](screenshots/21_kategori_daftar.png) |
| Kategori (tambah, nama ganda) | ![Kategori error](screenshots/22_kategori_tambah_error.png) |

### 7. Latihan pengayaan

| Latihan | Status | Keterangan |
|---|---|---|
| A. Class `Produk` | Selesai | `produk.php`: constructor, `ubahHarga()`, `tambahStok()`, `tampilkanInfo()`, property `private` |
| B. Form dinamis | Selesai | Form artikel (judul, kategori, status, tag, isi), validasi server, isian tetap terisi |
| C. Database | Selesai | Method artikel di `Database` dengan prepared statement, diuji dengan tanda kutip dan karakter khusus |
| D. Routing dan template | Selesai | Modul kategori (index, tambah, ubah), menu Kategori di sidebar, semua route di whitelist, route tidak valid menghasilkan 404 |

## Kendala dan Solusi


| Kendala | Penyebab | Solusi |
|---|---|---|
| `Class not found` | File class belum dimuat atau path salah | `require_once __DIR__ . '/class/...'` |
| `header('Location')` gagal setelah template dimuat | Output HTML sudah dikirim sebelum redirect | `ob_start()` di awal `index.php` |
| URL bersih menghasilkan 404 dari Apache | `RewriteBase` tidak sama dengan nama folder, atau `mod_rewrite` mati | Samakan `RewriteBase` dengan folder di `htdocs`, aktifkan `mod_rewrite` |
| Error koneksi tampil mentah pada PHP 8.1 ke atas | `new mysqli()` melempar exception sendiri | Mode laporan MySQLi dimatikan di class `Database` dan kegagalan dilempar ulang sebagai `RuntimeException` |
| Hapus lewat tautan GET berbahaya | Siapa pun dapat membuka URL penghapus | Hapus dipindah ke form POST dengan token CSRF |

## Jawaban Pertanyaan Pemahaman

Jawaban lengkap tersedia pada file `Jawaban_Praktikum_10_PHP_OOP_dan_Framework_Modular.pdf`. Ringkasannya:

1. **Class** adalah cetak biru, **object** adalah instance hasil `new`. Contoh: `Mobil` (class), `$mobilA` dan `$mobilB` (object).
2. **Constructor** memberi nilai awal property dan dijalankan otomatis saat object dibuat.
3. `public` dapat diakses dari mana saja, `private` hanya dari class itu sendiri, `protected` dari class dan turunannya.
4. `$this` adalah referensi ke object yang sedang menjalankan method.
5. File class hanya berisi deklarasi, jadi tidak menampilkan apa pun sampai dimuat dan object dibuat.
6. Alur Form: `require_once`, `new Form`, `addField` untuk tiap input, `displayForm()`.
7. Class `Database` mengurus koneksi dan operasi data, bukan tampilan atau validasi.
8. Konfigurasi dipisah agar dapat diganti per lingkungan tanpa mengubah class dan tidak ikut terunggah.
9. **Module** adalah fitur per topik, **template** adalah layout bersama.
10. `index.php` adalah gerbang tunggal: memuat class, membaca path, memilih route, dan merakit halaman.
11. `.htaccess` mengubah URL bukan-file menjadi `index.php/<path>` yang dibaca lewat `PATH_INFO`.
12. Whitelist mencegah pemanggilan file yang tidak direncanakan (path traversal).
13. SQL injection terjadi bila input digabung ke SQL; prepared statement memisahkan query dan data.
14. Browser, Apache + `.htaccess`, `index.php`, muat class, router + whitelist, header, modul (Form + Database), footer, respons HTML.

## Kesimpulan

Praktikum 10 mengembangkan aplikasi dari Praktikum 7 sampai 9. Pada Praktikum 7 input diproses dan divalidasi di server; pada Praktikum 8 data disimpan di MySQL lewat operasi CRUD; pada Praktikum 9 aplikasi dipecah menjadi template, helper, modul, dan router dengan whitelist. Praktikum ini menambahkan OOP: class `Form` dan `Database` menjadi class library yang dipakai ulang oleh semua modul, sehingga kode form dan query tidak lagi ditulis berulang. Konfigurasi dipisah di `config.php`, layout berada di `template/`, dan seluruh request melewati `index.php` dengan routing whitelist serta URL bersih melalui `.htaccess`. Modul `artikel`, `barang`, `kategori`, dan `user` membuktikan bahwa class library yang sama dapat dipakai pada fitur yang berbeda, dengan keamanan dari praktikum sebelumnya tetap dipertahankan: prepared statement, escaping output, validasi server, penghapusan lewat POST, dan token CSRF.


---

# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Praktikum 11 melanjutkan project Praktikum 10 (`lab10_php_oop`) tanpa membuat aplikasi baru. Fitur registrasi, login, logout, session, dan pembatasan akses berdasarkan login dan role ditambahkan ke struktur modular yang sudah ada.

## File yang Ditambah atau Diubah

| File | Status | Keterangan |
|---|---|---|
| `class/Auth.php` | Baru | `check()`, `user()`, `isAdmin()`, `requireLogin()`, `requireRole()` |
| `class/Database.php` | Diubah | Ditambah `findUserByEmail()` dan `registerUser()`; method CRUD lama tetap |
| `index.php` | Diubah | Memuat `Auth.php`, route baru, daftar `$protectedRoutes` dan `$adminRoutes` |
| `module/auth/register.php` | Baru | Form registrasi, validasi, `password_hash()` |
| `module/auth/login.php` | Baru | `password_verify()`, `session_regenerate_id(true)`, simpan data user ke session |
| `module/auth/logout.php` | Baru | Menghapus session dan cookie session |
| `module/dashboard/index.php` | Baru | Dashboard (wajib login) |
| `module/profil/index.php` | Baru | Profil: nama, email, role dari session |
| `module/admin/kelola.php` | Baru | Halaman khusus admin |
| `template/sidebar.php` | Diubah | Menu berubah sesuai status login dan role |
| `sql/praktikum11.sql` | Baru | Perubahan skema tabel `users` |

## Skema Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | |
| `nama` | VARCHAR(100) | |
| `email` | VARCHAR(120), UNIQUE | |
| `password_hash` | VARCHAR(255), NOT NULL, DEFAULT '' | Hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20), NOT NULL, DEFAULT 'user' | `user` atau `admin` |

Perubahan dijalankan dengan `sql/praktikum11.sql`.

## Daftar Route

| Route | Akses |
|---|---|
| `/auth/register`, `/auth/login` | Publik |
| `/artikel/index`, `/barang/index`, `/kategori/index` | Publik (hanya melihat data) |
| `/auth/logout` | Pengguna login |
| `/dashboard/index`, `/profil/index` | Wajib login |
| `/artikel/tambah`, `/artikel/ubah`, `/artikel/hapus` | Wajib login |
| `/barang/tambah`, `/barang/ubah`, `/barang/hapus` | Wajib login |
| `/kategori/tambah`, `/kategori/ubah` | Wajib login |
| `/admin/kelola` | Wajib login dan role `admin` |
| `/user/index`, `/user/tambah`, `/user/hapus` | Wajib login dan role `admin` |

Route di luar daftar menghasilkan halaman 404. Pemeriksaan akses dilakukan di `index.php` (sisi server), bukan hanya dengan menyembunyikan menu.

## Akun Uji

| Email | Role | Password |
|---|---|---|
| `admin@example.com` | admin | diberikan terpisah, tidak ditulis di repository |
| `user@example.com` | user | diberikan terpisah, tidak ditulis di repository |

Role `admin` diatur lewat phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Form registrasi publik selalu membuat akun dengan role `user`. Pilihan role tidak disediakan di form.

## Langkah Menjalankan

1. Nyalakan Apache dan MySQL di XAMPP; letakkan project di `htdocs/lab10_php_oop`.
2. Jalankan `sql/setup.sql` lalu `sql/praktikum11.sql` di phpMyAdmin (database `latihan_oop`).
3. Pastikan `mod_rewrite` aktif dan `RewriteBase` di `.htaccess` sesuai nama folder.
4. Buka `http://localhost/lab10_php_oop/auth/register`, daftarkan akun, lalu login.

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Buka `/auth/register` | Form registrasi tampil |
| 2 | Registrasi dengan konfirmasi password berbeda | Ditolak: "Konfirmasi password tidak sama." |
| 3 | Registrasi valid | Data tersimpan, `password_hash` berformat `$2y$10$...` |
| 4 | Login dengan password salah | Ditolak dengan pesan umum |
| 5 | Login benar | Session dibuat, dashboard terbuka |
| 6 | Logout | Session dan cookie dihapus, kembali ke login |
| 7 | Akses `/dashboard/index` tanpa login | Dialihkan ke login: "Silakan login terlebih dahulu." |
| 8 | Akses `/foo/bar` | 404 |
| 9 | User biasa membuka `/user/index` | 403 |
| 10 | Admin membuka `/admin/kelola` dan `/user/index` | Halaman terbuka |
| 11 | CRUD kategori setelah login | Tambah dan ubah tetap berjalan |

Screenshot disimpan di folder `screenshots/` (nomor 22 sampai 30): struktur direktori, registrasi, hash password, login, dashboard, logout, akses tanpa login, 403 untuk user, dan halaman admin.

## Kendala dan Solusi

1. **Kolom `password_hash` NOT NULL bentrok dengan modul User Praktikum 10.** Modul `user/tambah` dari Praktikum 10 menambah user hanya dengan nama dan email, sehingga akan gagal jika kolom `password_hash` wajib diisi tanpa nilai bawaan. Solusi: kolom dibuat `NOT NULL DEFAULT ''`. Hash kosong tidak pernah lolos `password_verify()`, sehingga akun lama tidak bisa login dan tetap aman. Modul `user/*` juga dibatasi untuk admin karena dapat menghapus akun.
2. **URL pada modul memakai path tetap `/Lab10Web/`, sedangkan project memakai folder `lab10_php_oop`.** Mengikuti contoh modul apa adanya akan membuat redirect salah alamat. Solusi: memakai helper `url()` dan `redirect()` yang sudah ada dari Praktikum 9 dan 10, sehingga URL mengikuti folder project secara otomatis.
3. **Redirect `header("Location: ...")` dipanggil setelah `template/header.php` sudah menghasilkan HTML**, yang dapat memicu error *headers already sent*. Solusi: `index.php` memakai `ob_start()` sehingga output ditahan, dan pengecekan akses dilakukan di router sebelum template dimuat.



# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

**Nama:** Naifah Alya Kamilah  
**NIM:** 312510193  
**Kelas:** I251B  
**Mata Kuliah:** Pemrograman Web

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

## Screenshot

**Struktur direktori**

![Struktur direktori](screenshots/screenshots/22_p11_struktur_direktori.png)

**Struktur tabel users**

![Struktur tabel users](screenshots/screenshots/22b_p11_struktur_tabel_users.png)

**Registrasi berhasil**

![Registrasi berhasil](screenshots/screenshots/23_p11_registrasi_berhasil.png)

**Registrasi gagal konfirmasi**

![Registrasi gagal konfirmasi](screenshots/screenshots/23a_p11_registrasi_gagal_konfirmasi.png)

**Hash password database**

![Hash password database](screenshots/screenshots/24_p11_hash_password_database.png)

**Login gagal**

![Login gagal](screenshots/screenshots/25_p11_login_gagal.png)

**Dashboard**

![Dashboard](screenshots/screenshots/26_p11_dashboard.png)

**Logout**

![Logout](screenshots/screenshots/27_p11_logout.png)

**Akses tanpa login**

![Akses tanpa login](screenshots/screenshots/28_p11_akses_tanpa_login.png)

**Role user 403**

![Role user 403](screenshots/screenshots/29_p11_role_user_403.png)

**Role admin kelola**

![Role admin kelola](screenshots/screenshots/30_p11_role_admin_kelola.png)

**Role admin data user**

![Role admin data user](screenshots/screenshots/30b_p11_role_admin_data_user.png)

**Route 404**

![Route 404](screenshots/screenshots/31_p11_route_404.png)

**Crud kategori tambah**

![Crud kategori tambah](screenshots/screenshots/32_p11_crud_kategori_tambah.png)

**Crud kategori daftar**

![Crud kategori daftar](screenshots/screenshots/33_p11_crud_kategori_daftar.png)

**Crud kategori ubah**

![Crud kategori ubah](screenshots/screenshots/34_p11_crud_kategori_ubah.png)

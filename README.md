# Lab10Web - PHP OOP, Autentikasi, dan Integrasi API

**Nama:** Naifah Alya Kamilah

**NIM:** 312510193

**Kelas:** I251B

**Mata Kuliah:** Pemrograman Web (Praktikum 10, 11, dan 12)

## Deskripsi Project

Satu aplikasi PHP modular yang dikembangkan bertahap tanpa membuat aplikasi baru:

| Praktikum | Topik | Branch |
|---|---|---|
| 10 | PHP OOP dan framework modular (class `Form` dan `Database`, front controller, routing, template) | `main` |
| 11 | Autentikasi dan manajemen sesi (registrasi, login, logout, role) | `praktikum-11` |
| 12 | Integrasi API dan web dinamis (REST API, JSON, Fetch/AJAX) | `praktikum-12` |

Pembahasan Praktikum 10 dan 11 dibuat ringkas; Praktikum 12 dibahas lengkap di bagian paling bawah.

## Kebutuhan Perangkat dan Instalasi

- XAMPP (Apache dan MySQL/MariaDB), **PHP 8.0 atau lebih baru**, `mod_rewrite` aktif dan `AllowOverride All`
- Visual Studio Code dan browser

1. Letakkan folder project di `C:\xampp\htdocs\lab10_php_oop` (sesuai `RewriteBase` pada `.htaccess`; jika nama folder lain, ubah `RewriteBase`).
2. Jalankan Apache dan MySQL.
3. Di phpMyAdmin (tab SQL), jalankan `sql/setup.sql`, lalu `sql/praktikum11.sql`. Database `latihan_oop` berisi tabel `users`, `artikel`, `kategori`, dan `data_barang`.
4. Sesuaikan `config.php` bila perlu (bawaan: `localhost`, user `root`, password kosong).
5. Buka `http://localhost/lab10_php_oop/`.

## Struktur Folder

```
lab10_php_oop/
├── .htaccess               # URL rewrite ke index.php (PATH_INFO)
├── config.php              # Konfigurasi database
├── index.php               # Front controller, router whitelist, proteksi route
├── api/
│   └── artikel.php         # [P12] Endpoint REST artikel (JSON)
├── assets/
│   ├── css/style.css
│   └── js/artikel-api.js   # [P12] Fetch/AJAX
├── class/
│   ├── Database.php        # Koneksi dan operasi database (MySQLi)
│   ├── Form.php            # Form dinamis
│   └── Auth.php            # [P11] Cek login dan role
├── helpers/functions.php   # e(), url(), flash message, CSRF, validasi
├── module/
│   ├── artikel/            # CRUD artikel (+ api-demo.php [P12])
│   ├── barang/  kategori/  user/
│   ├── auth/               # [P11] register, login, logout
│   ├── dashboard/  profil/  admin/   # [P11]
├── template/               # header.php, sidebar.php, footer.php
├── sql/                    # setup.sql, praktikum11.sql
├── screenshots/            # Bukti hasil praktikum (p12/ untuk Praktikum 12)
└── (mobil.php, mahasiswa.php, produk.php, form_input.php, terima.php,
     test_koneksi.php, latihan_db.php, tambah_user.php: latihan Praktikum 10)
```

## Daftar Route

URL berbentuk `/lab10_php_oop/<modul>/<halaman>`. Hanya route pada whitelist yang dimuat; lainnya menghasilkan 404.

| Route | Akses |
|---|---|
| `artikel/index` (default), `barang/index`, `kategori/index`, `artikel/api-demo`, `auth/login`, `auth/register` | Publik |
| `artikel/tambah, ubah, hapus`, `barang/tambah, ubah, hapus`, `kategori/tambah, ubah`, `dashboard/index`, `profil/index`, `auth/logout` | Wajib login |
| `admin/kelola`, `user/index, tambah, hapus` | Wajib login dan role `admin` |
| `api/artikel.php` (file mandiri, bukan route) | GET publik; POST, PUT, PATCH, DELETE wajib login |

---

# Praktikum 10: PHP OOP dan Framework Modular (ringkasan)

Class `Form` (field text, textarea, select, radio, checkbox, password) dan class `Database` (MySQLi, prepared statement) dipakai ulang oleh semua modul. Aplikasi disusun dengan `class/`, `module/`, `template/`, dan `config.php`; semua request lewat `index.php` dengan routing whitelist dan URL bersih lewat `.htaccess`. CRUD dari praktikum sebelumnya dipindah menjadi modul `artikel`, `barang`, `kategori`, dan `user`. Pengayaan A sampai D (class `Produk`, form artikel dengan validasi, method database, modul kategori) sudah dikerjakan.

| Bukti | Screenshot |
|---|---|
| Class Mobil dan Mahasiswa | ![Mobil](screenshots/01_class_mobil.png) ![Mahasiswa](screenshots/02_latihan_mahasiswa.png) |
| Class Form | ![Form](screenshots/04_form_hasil.png) |
| Koneksi Database | ![Database](screenshots/06_database_koneksi.png) |
| Struktur direktori dan template | ![Struktur](screenshots/09_struktur_direktori.png) ![Template](screenshots/10_template.png) |
| Routing dan 404 | ![Routing](screenshots/11_routing_index.png) ![404](screenshots/13_routing_404.png) |
| CRUD artikel | ![Daftar](screenshots/14_crud_daftar.png) ![Tambah](screenshots/15_crud_tambah.png) |

---

# Praktikum 11: Autentikasi dan Manajemen Sesi (ringkasan)

Ditambahkan `class/Auth.php` (`check()`, `user()`, `isAdmin()`, `requireLogin()`, `requireRole()`), method `findUserByEmail()` dan `registerUser()` di `Database`, modul `auth/`, `dashboard/`, `profil/`, `admin/`, serta menu sidebar yang berubah sesuai status login. Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`; `session_regenerate_id(true)` dipanggil setelah login; akses dibatasi di router (`$protectedRoutes` dan `$adminRoutes`), bukan hanya dengan menyembunyikan menu. Form registrasi selalu membuat role `user`; role `admin` diatur lewat phpMyAdmin.

Skema `users`: `id`, `nama`, `email` (unique), `password_hash` (`NOT NULL DEFAULT ''`), `role` (`user` atau `admin`). Akun uji: `admin@example.com` (admin) dan `user@example.com` (user); password tidak ditulis di repository.

| Bukti | Screenshot |
|---|---|
| Hash password di database | ![Hash](screenshots/screenshots/24_p11_hash_password_database.png) |
| Dashboard setelah login | ![Dashboard](screenshots/screenshots/26_p11_dashboard.png) |
| Akses tanpa login dialihkan | ![Tanpa login](screenshots/screenshots/28_p11_akses_tanpa_login.png) |
| Role user ke route admin (403) | ![403](screenshots/screenshots/29_p11_role_user_403.png) |

# Praktikum 12: Integrasi API dan Web Dinamis

Praktikum 12 melanjutkan project yang sama (Praktikum 10 dan 11) tanpa membuat aplikasi baru. Ditambahkan **REST API** untuk resource artikel yang mengirim JSON, dan halaman yang mengambil serta mengirim data memakai **Fetch API (AJAX)** sehingga halaman tidak perlu dimuat ulang. Seluruh class, modul CRUD, template, routing, dan autentikasi lama dipertahankan.

## 1. Gambaran Alur

```
Browser: halaman /artikel/api-demo  (dirender router + template seperti biasa)
   │  1. Halaman selesai dimuat -> JavaScript menjalankan loadArtikel()
   │  2. fetch('GET /api/artikel.php')
   ▼
Apache -> api/artikel.php        (file mandiri: tidak lewat router dan template)
   │  session_start -> cek method -> buka Database -> proses -> kirim JSON
   ▼
Response: status HTTP + JSON
   │
   ▼
JavaScript: response.ok? -> response.json() -> buat elemen HTML dengan textContent
```

Dua jalur ini sengaja dipisah. Halaman demo tetap dirender oleh `index.php` (router, header, sidebar, footer). Endpoint API dibuat sebagai **file PHP mandiri** karena router membungkus semua keluaran dengan HTML template, sedangkan API harus mengirim JSON murni. Request ke `/api/artikel.php` tidak ikut diarahkan ke `index.php` karena aturan `.htaccess` hanya meneruskan request yang **bukan** file atau folder fisik (`RewriteCond %{REQUEST_FILENAME} !-f`).

## 2. Konsep yang Dipakai

| Istilah | Penjelasan | Pada project ini |
|---|---|---|
| API | Antarmuka komunikasi antarperangkat lunak | JavaScript (frontend) meminta data artikel ke PHP (backend) |
| REST API | API berbasis resource dan method HTTP | Resource `artikel`, aksi ditentukan method HTTP |
| Endpoint | Alamat resource yang menerima request | `/api/artikel.php` dan `/api/artikel.php?id=5` |
| Request | Pesan dari client: method, URL, header, body | `fetch(url, { method, headers, body })` |
| Response | Balasan server: status, header, body | Status HTTP + body JSON |
| JSON | Format pertukaran data berbentuk teks | `json_encode()` di PHP, `response.json()` di JavaScript |
| Fetch/AJAX | Request HTTP asynchronous dari JavaScript | `artikel-api.js` |

## 3. File yang Ditambah atau Diubah

| File | Status | Keterangan |
|---|---|---|
| `api/artikel.php` | Baru | Endpoint REST: GET, POST, PUT, PATCH, DELETE |
| `assets/js/artikel-api.js` | Baru | Fetch: daftar, tambah, ubah, hapus |
| `module/artikel/api-demo.php` | Baru | Halaman pemanggil API dan form artikel |
| `index.php` | Diubah | Route `artikel/api-demo` masuk whitelist |
| `template/sidebar.php` | Diubah | Menu "Demo API" |
| `class/Database.php` | Diubah | `getArtikel()` ikut mengambil `created_at`; method lain tidak berubah |
| `assets/css/style.css` | Diubah | Gaya tampilan daftar artikel API |

`$conn` pada `Database` tetap `protected`. Endpoint tidak mengaksesnya langsung, tetapi memakai method publik yang sudah ada: `getAllArtikel()`, `getArtikel()`, `insertArtikel()`, `updateArtikel()`, `deleteArtikel()`, dan `insertId()`. Enkapsulasi class tetap terjaga.

## 4. Cara Kerja Endpoint `api/artikel.php`

### 4.1 Persiapan

```php
ini_set('display_errors', '0');          // notice PHP tidak boleh merusak JSON
session_start();                         // sebelum output apa pun
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
require_once __DIR__ . '/../helpers/functions.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
```

`validasiArtikel()` dan daftar kategori/status/tag diambil dari `helpers/functions.php`, jadi aturan validasi API **sama persis** dengan form artikel Praktikum 10.

### 4.2 Fungsi bantu

| Fungsi | Tugas |
|---|---|
| `kirimJson($status, $isi)` | Mengirim status HTTP dan JSON, lalu `exit` |
| `kirimError($status, $pesan, $errors)` | Respons gagal dengan `success: false` |
| `formatArtikel($row)` | Mengubah baris database ke bentuk JSON. Kolom `tag` di database berupa teks `"PHP,OOP"`, di API menjadi array `["PHP","OOP"]` |
| `ambilId()` | Membaca `?id=` dengan `filter_input(FILTER_VALIDATE_INT)`; hanya menerima bilangan bulat > 0 |
| `bacaBodyJson()` | Membaca `php://input` dengan `json_decode`; body bukan JSON objek yang valid dijawab 400 |
| `wajibLoginDanCsrf()` | 401 bila belum login, 403 bila token CSRF salah |
| `susunInput($json, $dasar)` | Menggabungkan input JSON dengan nilai dasar; nilai yang bukan string dijadikan kosong agar ditolak validasi |

### 4.3 Urutan pemeriksaan

Setiap request melewati pemeriksaan berurutan. Request berhenti di pemeriksaan pertama yang gagal.

| Urutan | Pemeriksaan | Gagal -> status |
|---|---|---|
| 1 | Method termasuk GET, POST, PUT, PATCH, DELETE | 405 (+ header `Allow`) |
| 2 | Koneksi database dan seluruh proses tanpa exception | 500 |
| 3 | (method tulis) Sudah login | 401 |
| 4 | (method tulis) Token CSRF cocok | 403 |
| 5 | (PUT, PATCH, DELETE) `id` valid | 400 |
| 6 | (PUT, PATCH, DELETE) Artikel dengan `id` tersebut ada | 404 |
| 7 | (POST, PUT, PATCH) Body berupa JSON valid | 400 |
| 8 | (POST, PUT, PATCH) Lolos `validasiArtikel()` | 400 + daftar `errors` |
| 9 | Query berhasil dijalankan | 500 bila gagal; 200 atau 201 bila berhasil |

Urutan ini sengaja dibuat: login diperiksa sebelum validasi agar pengguna yang belum login tidak mendapat informasi tentang struktur data.

### 4.4 Perilaku tiap method

- **GET**: tanpa `id` mengembalikan seluruh artikel beserta `count`. Dengan `?id=N` mengembalikan satu artikel, atau 404 bila tidak ada. Tabel kosong menghasilkan `"data": []`, bukan error.
- **POST**: membuat artikel. `kategori`, `status`, dan `tag` opsional (bawaan: `Berita`, `draft`, tanpa tag). Berhasil -> 201 dan `id` artikel baru dari `insertId()`.
- **PUT**: mengganti **seluruh** resource. `judul` dan `isi` wajib; field lain yang tidak dikirim kembali ke nilai bawaan.
- **PATCH**: mengubah **sebagian**. Data lama dimuat dulu sebagai nilai dasar, lalu ditimpa field yang dikirim. Mengirim `{"judul":"Baru"}` tidak mengubah isi, kategori, status, maupun tag.
- **DELETE**: menghapus artikel; hanya butuh `?id=N` tanpa body.

`id` dikirim lewat query string (`?id=5`) sesuai petunjuk modul, sehingga satu file endpoint melayani semua method.

## 5. Dokumentasi Endpoint

Base URL: `http://localhost/lab10_php_oop/api/artikel.php`

| Method | URL | Akses | Sukses |
|---|---|---|---|
| GET | `/api/artikel.php` | Publik | 200 |
| GET | `/api/artikel.php?id=5` | Publik | 200 |
| POST | `/api/artikel.php` | Login + CSRF | 201 |
| PUT | `/api/artikel.php?id=5` | Login + CSRF | 200 |
| PATCH | `/api/artikel.php?id=5` | Login + CSRF | 200 |
| DELETE | `/api/artikel.php?id=5` | Login + CSRF | 200 |

### Header request

| Header | Dipakai pada | Keterangan |
|---|---|---|
| `Content-Type: application/json` | POST, PUT, PATCH | Body berupa JSON |
| `X-CSRF-Token: <token>` | POST, PUT, PATCH, DELETE | Token session; dibaca dari atribut `data-csrf` halaman demo |
| Cookie session | POST, PUT, PATCH, DELETE | Dikirim otomatis oleh browser setelah login |

### Field body

| Field | Wajib | Aturan |
|---|---|---|
| `judul` | Ya (POST, PUT) | Teks, 1 sampai 200 karakter |
| `isi` | Ya (POST, PUT) | Teks tidak kosong |
| `kategori` | Tidak | `Berita`, `Tutorial`, atau `Opini` |
| `status` | Tidak | `draft` atau `terbit` |
| `tag` | Tidak | Array berisi `PHP`, `OOP`, `MySQL`, `Web` |

### Contoh request dan response

**GET daftar -> 200**

```json
{
  "success": true,
  "count": 1,
  "data": [
    { "id": 1, "judul": "Belajar API", "kategori": "Tutorial", "status": "terbit",
      "tag": ["PHP", "Web"], "isi": "REST API memakai HTTP dan JSON.",
      "created_at": "2026-12-14 06:19:51" }
  ]
}
```

**POST -> 201** (request: `{"judul":"Belajar API","isi":"REST API memakai HTTP dan JSON.","kategori":"Tutorial","tag":["PHP","Web"]}`)

```json
{ "success": true, "message": "Artikel berhasil ditambahkan.", "id": 1 }
```

**POST tidak valid -> 400** (request: `{"judul":"","isi":""}`)

```json
{ "success": false, "message": "Data tidak valid.",
  "errors": { "judul": "Judul wajib diisi (maksimal 200 karakter).",
              "isi": "Isi artikel wajib diisi." } }
```

**PATCH -> 200** (request: `{"judul":"Judul Baru","status":"terbit"}`)

```json
{ "success": true, "message": "Artikel berhasil diperbarui." }
```

**DELETE -> 200**

```json
{ "success": true, "message": "Artikel berhasil dihapus." }
```

**Respons gagal lain** (semua berupa JSON, tidak pernah redirect HTML):

| Status | Contoh `message` |
|---|---|
| 401 | `Silakan login terlebih dahulu.` |
| 403 | `Token CSRF tidak valid. Muat ulang halaman lalu coba lagi.` |
| 404 | `Artikel tidak ditemukan.` |
| 405 | `Method tidak diizinkan.` |
| 500 | `Terjadi kesalahan pada server.` |

## 6. Cara Kerja Frontend (`assets/js/artikel-api.js`)

### 6.1 Konfigurasi dari PHP, bukan ditulis tetap

Halaman demo menaruh URL endpoint dan token CSRF pada elemen daftar:

```html
<div id="daftar-artikel" data-api="<?= e(url('api/artikel.php')) ?>"
     data-csrf="<?= e(csrf_token()) ?>">
```

JavaScript membacanya lewat `container.dataset.api` dan `container.dataset.csrf`. Dengan begitu tidak ada path folder (`/lab10_php_oop/`) yang ditulis tetap di file JS, dan token tidak perlu disimpan di tempat lain.

### 6.2 Pembungkus Fetch `panggilApi()`

```js
async function panggilApi(url, opsi = {}) {
    const response = await fetch(url, opsi);
    let body = null;
    try { body = await response.json(); }
    catch (e) { throw new Error('Respons server bukan JSON (HTTP ' + response.status + ')'); }
    if (!response.ok || !body.success) {
        const detail = body.errors ? ' ' + Object.values(body.errors).join(' ') : '';
        throw new Error((body.message || 'HTTP ' + response.status) + detail);
    }
    return body;
}
```

Fungsi ini memusatkan tiga hal: memeriksa `response.ok` (Fetch tidak melempar error untuk status 4xx/5xx), membaca JSON dengan aman, dan mengubah respons gagal menjadi `Error` berisi pesan dari server. Semua operasi memakainya, jadi penanganan error seragam.

### 6.3 State tampilan daftar (`loadArtikel()`)

| State | Kapan | Tampilan |
|---|---|---|
| Loading | Request sedang berjalan | "Memuat data..." |
| Empty | `data` berupa array kosong | "Belum ada artikel." |
| Error | Jaringan putus, server mati, atau status error | "Gagal memuat data: ..." (detail juga di Console) |
| Sukses | Ada data | Satu `<article>` per artikel |

### 6.4 Form: satu form untuk tambah dan ubah

- Mode **tambah**: submit mengirim `POST` berisi `judul`, `kategori`, `status`, `isi`.
- Mode **ubah**: tombol "Ubah" pada artikel mengisi form dan menyimpan `id`; submit mengirim `PATCH ?id=N`. PATCH dipilih (bukan PUT) karena form tidak memuat `tag`, sehingga tag artikel tetap utuh.
- Setelah berhasil: pesan sukses tampil, form dikosongkan, lalu `loadArtikel()` dipanggil lagi. Seluruhnya tanpa reload halaman.
- Setelah gagal: pesan error dari server tampil di bawah form (contoh: "Silakan login terlebih dahulu." atau pesan validasi per field).
- Tombol "Hapus" meminta konfirmasi, lalu mengirim `DELETE ?id=N`.

### 6.5 Menampilkan data dengan aman

Elemen dibuat dengan `document.createElement()` dan diisi **`textContent`**, bukan `innerHTML`. Judul seperti `<b>tes</b>` atau isi berisi `<script>` tampil sebagai teks biasa dan tidak dieksekusi (mencegah XSS).

## 7. Keamanan API

| Ancaman | Perlindungan |
|---|---|
| Input tidak valid atau dimanipulasi | Validasi di server dengan `validasiArtikel()`; validasi di browser hanya membantu pengguna |
| SQL injection | Semua query memakai prepared statement lewat class `Database` |
| Akses tulis tanpa izin | Method tulis wajib login; hasilnya 401 JSON, bukan redirect |
| CSRF (cookie session dikirim otomatis oleh browser) | Token CSRF pada header `X-CSRF-Token`, dibandingkan dengan `hash_equals()` |
| Kebocoran detail error | Exception hanya ke `error_log`; client menerima pesan umum; `display_errors` dimatikan |
| XSS | `textContent` di frontend; `htmlspecialchars` pada halaman PHP |
| Kebocoran data sensitif | `password_hash` dan data user tidak pernah ada di respons |
| Salah tafsir tipe konten | `Content-Type: application/json; charset=utf-8` dan `X-Content-Type-Options: nosniff` |
| Penyadapan | Gunakan HTTPS pada server publik |

## 8. Pengujian

### 8.1 Hasil skenario

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | GET `/api/artikel.php` | 200 dan JSON daftar artikel | Lulus |
| 2 | GET saat tabel kosong | `"data": []`; halaman menampilkan "Belum ada artikel." | Lulus |
| 3 | POST tanpa judul/isi | 400 dan pesan validasi per field | Lulus |
| 4 | POST tanpa login | 401 dan JSON | Lulus |
| 5 | POST valid setelah login | 201 dan data tersimpan di database | Lulus |
| 6 | Method tidak didukung (OPTIONS) | 405 | Lulus |
| 7 | Database tidak tersedia | 500 dengan pesan umum | Lulus |
| 8 | Fetch gagal (server/jaringan mati) | Pesan error tampil di halaman | Lulus |
| 9 | Data berisi `<b>` atau `<script>` | Tampil sebagai teks | Lulus |
| 10 | POST login tanpa token CSRF | 403 | Lulus |
| 11 | PATCH, PUT, DELETE; `id` tidak ada | 200, atau 404 bila `id` tidak ada | Lulus |
| 12 | `?id=abc` | 400 | Lulus |
| 13 | CRUD dan autentikasi Praktikum 10-11 | Tetap berjalan | Lulus |

### 8.2 Cara menguji

**DevTools -> Network.** Muat halaman demo, buka tab Network, filter Fetch/XHR. Klik request `artikel.php` untuk melihat URL, method, status, *Payload* (body JSON yang dikirim), dan *Response*. Kolom *Headers* menunjukkan `Content-Type` dan `X-CSRF-Token`.

**DevTools -> Console** (saat sudah login di halaman demo). Token CSRF diambil dari halaman:

```js
const API = document.getElementById('daftar-artikel').dataset.api;
const TOKEN = document.getElementById('daftar-artikel').dataset.csrf;

// 405: method tidak didukung
fetch(API, { method: 'OPTIONS' }).then(r => console.log(r.status));

// 403: login benar, tetapi tanpa token CSRF
fetch(API, { method: 'POST', headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ judul: 'a', isi: 'b' }) }).then(r => console.log(r.status));

// 400: dengan token, tetapi data kosong
fetch(API, { method: 'POST',
  headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': TOKEN },
  body: JSON.stringify({ judul: '', isi: '' }) }).then(r => r.json()).then(console.log);

// 404: id tidak ada
fetch(API + '?id=99999').then(r => console.log(r.status));
```

**Skenario 4 (tanpa login):** logout, buka halaman demo, lalu coba simpan artikel; halaman menampilkan "Gagal: Silakan login terlebih dahulu." dan Network menunjukkan status 401.

**Skenario 7 dan 8:** matikan MySQL (skenario 7) atau Apache (skenario 8), lalu muat ulang halaman demo atau buka `/api/artikel.php`.

**phpMyAdmin:** buka tabel `artikel` untuk membuktikan data benar-benar tersimpan, berubah, atau terhapus.

## 9. Hasil Praktikum

| Bukti | Screenshot |
|---|---|
| Struktur direktori | ![Struktur](screenshots/p12/35_p12_struktur_direktori.png) |
| JSON endpoint di browser | ![JSON](screenshots/p12/36_p12_json_get.png) |
| Halaman demo memuat data lewat Fetch | ![Demo](screenshots/p12/37_p12_demo_get.png) |
| Network tab: GET 200 | ![Network GET](screenshots/p12/38_p12_network_get.png) |
| POST berhasil (201) di Network tab | ![POST](screenshots/p12/39_p12_post_201.png) |
| Data tersimpan di phpMyAdmin | ![Database](screenshots/p12/40_p12_db_tersimpan.png) |
| POST tidak valid (400) | ![400](screenshots/p12/41_p12_post_400.png) |
| POST tanpa login (401) | ![401](screenshots/p12/42_p12_post_401.png) |
| Data berisi HTML tampil sebagai teks | ![XSS](screenshots/p12/43_p12_html_sebagai_teks.png) |
| PATCH dan DELETE (pengayaan) | ![PATCH DELETE](screenshots/p12/44_p12_patch_delete.png) |

## 10. Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| `$db->conn` tidak dapat diakses dari endpoint | `$conn` pada `Database` bersifat `protected`, sedangkan contoh modul memakai `$db->conn` | Memakai method publik yang sudah ada (`getAllArtikel()`, `insertArtikel()`, `insertId()`, dan seterusnya); enkapsulasi tetap terjaga |
| `INSERT` contoh modul gagal | Tabel `artikel` punya kolom `kategori`, `status`, `tag` selain `judul` dan `isi` | Field tambahan diterima secara opsional dengan nilai bawaan dan divalidasi dengan `validasiArtikel()` |
| Path `/Lab10Web/` pada contoh modul salah | Folder project bernama `lab10_php_oop` | URL dibuat `url('api/artikel.php')` di PHP lalu diteruskan ke JS lewat `data-api` |
| API malah mengirim redirect HTML | `Auth::requireLogin()` melakukan redirect, padahal API harus mengirim JSON | Endpoint memeriksa `Auth::check()` sendiri dan mengirim 401 JSON |
| Endpoint berbasis cookie session rentan CSRF | Browser otomatis mengirim cookie session | Token CSRF dikirim lewat header `X-CSRF-Token` dan diperiksa di server |
| JSON rusak oleh teks error PHP | Notice atau warning PHP tercetak ke body | `display_errors` dimatikan di endpoint; error ditulis ke log |

## 11. Jawaban Pertanyaan Pemahaman

Jawaban lengkap tersedia pada file `Jawaban_Praktikum_12_Integrasi_API_dan_Web_Dinamis.pdf`. Ringkasannya:

1. **API** adalah antarmuka komunikasi antarperangkat lunak. **REST API** adalah API berbasis resource dan method HTTP.
2. **Endpoint** adalah alamat resource yang menerima request, misalnya `GET /api/artikel.php`.
3. **GET** membaca, **POST** membuat, **PUT** mengganti seluruh resource, **PATCH** mengubah sebagian, **DELETE** menghapus.
4. JSON ringkas, mudah dibaca, dan didukung langsung oleh JavaScript dan PHP.
5. Body JSON membawa data terstruktur dan dibaca lewat `php://input`; form-urlencoded berupa pasangan `key=value` datar dan dibaca lewat `$_POST`.
6. Fetch tidak melempar error untuk status 4xx/5xx; tanpa memeriksa `response.ok`, respons error diproses seolah berhasil.
7. `JSON.stringify()` mengubah objek JavaScript menjadi teks JSON; `response.json()` mengubah body respons menjadi objek.
8. Request dapat dibuat tanpa halaman web (Postman, curl, Console), sehingga validasi JavaScript mudah dilewati.
9. Browser otomatis mengirim cookie session, sehingga situs lain dapat memicu aksi tulis atas nama pengguna yang login; token CSRF mencegahnya.
10. **401** belum login, **403** tidak berhak, **404** resource tidak ada, **500** kesalahan server.

## Kesimpulan

Praktikum 12 mengubah aplikasi modular menjadi aplikasi dinamis: data artikel kini dapat dibaca dan diubah lewat REST API berformat JSON, dan halaman memperbaruinya dengan Fetch tanpa reload. Endpoint memakai kembali class `Database`, validasi, session, dan token CSRF dari praktikum sebelumnya, sehingga tidak ada logika yang ditulis ganda. Status HTTP yang tepat, pesan error yang aman, serta pemisahan antara jalur halaman (router) dan jalur API membuat setiap lapisan memiliki tanggung jawab yang jelas.


---

# Praktikum 13: Testing, Debugging, Performa, dan Usability

## Perubahan
- Daftar artikel memakai pagination (10 data) dan pencarian judul AJAX dengan debounce (`api/artikel-list.php`, `assets/js/artikel-list.js`).
- File latihan (`latihan_db.php`, `tambah_user.php`, `test_koneksi.php`) dan folder internal diblokir lewat `.htaccess` (403).
- Hapus artikel dan barang hanya untuk admin, termasuk `DELETE` pada `api/artikel.php`. Ini memperbarui aturan akses di bagian sebelumnya.
- Tamu hanya melihat artikel terbit, dan tombol aksi disembunyikan sesuai hak akses.
- Detail error hanya ditulis ke log. Halaman login/registrasi dialihkan jika sudah login.

## Lingkungan pengujian
Windows (versi: diisi), XAMPP: Apache 2.4.58, PHP 8.2.12, MariaDB (versi: diisi), database `latihan_oop`, Chrome/Chromium 159, localhost. Data uji: 500 artikel dummy.

## Temuan
| No | Temuan | Dampak | Prioritas | Perbaikan | Uji ulang |
|---|---|---|---|---|---|
| 1 | Daftar artikel fatal error, `Unknown column 'kategori'` | Daftar tidak bisa dibuka | Tinggi | `ALTER TABLE artikel` | PASS |
| 2 | File latihan terbuka tanpa login | Data user bocor, orang luar bisa menambah data | Tinggi | Blokir di `.htaccess` | diisi |
| 3 | User biasa bisa menghapus artikel | Data hilang | Tinggi | Hapus hanya admin | diisi |
| 4 | Detail error dan path server tampil | Informasi internal bocor | Sedang | `display_errors` mati, pesan umum | diisi |
| 5 | Tombol Tambah/Ubah/Hapus tampil untuk tamu | Membingungkan pengguna | Sedang | Sembunyikan sesuai hak akses | diisi |
| 6 | Semua artikel dimuat sekaligus (495 kB) | Halaman berat | Sedang | Pagination | diisi |
| 7 | Halaman login terbuka saat sudah login | Membingungkan pengguna | Rendah | Dialihkan ke dashboard | diisi |

## Test case
| ID | Skenario | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|
| TC-01 | Login benar | Masuk ke dashboard |  |  |
| TC-02 | Password salah | Ditolak dengan pesan umum |  |  |
| TC-03 | Dashboard tanpa login | Dialihkan ke login |  |  |
| TC-04 | Logout lalu tekan Back dan muat ulang | Halaman terlindungi meminta login |  |  |
| TC-05 | Simpan form artikel kosong | Validasi tampil, data tidak disimpan |  |  |
| TC-06 | Tambah artikel | Tampil di daftar |  |  |
| TC-07 | Ubah artikel | Perubahan tersimpan |  |  |
| TC-08 | Admin menghapus artikel uji | Konfirmasi tampil, data terhapus |  |  |
| TC-09 | GET `api/artikel.php?id=` ID valid | 200, JSON |  |  |
| TC-10 | GET `api/artikel.php?id=999999` | 404, pesan tanpa detail internal |  |  |
| AJ-01 | Buka daftar artikel | Maksimal 10 data |  |  |
| AJ-02 | Klik Berikutnya | Data berganti tanpa reload |  |  |
| AJ-03 | Klik Sebelumnya | Kembali ke halaman sebelumnya |  |  |
| AJ-04 | Cari kata yang ada | Hanya data cocok |  |  |
| AJ-05 | Cari kata acak | Data tidak ditemukan |  |  |
| AJ-06 | Cari saat di halaman terakhir | Mulai dari halaman 1 |  |  |
| AJ-07 | Kosongkan pencarian | Semua data kembali |  |  |
| AJ-08 | Blokir request `artikel-list.php` | Pesan gagal, halaman tidak rusak |  |  |
| AJ-09 | `api/artikel-list.php?page=999` | Halaman terakhir ditampilkan |  |  |
| AJ-10 | Cari `%` atau `_` | Dianggap karakter biasa |  |  |
| AJ-11 | Judul berisi tag HTML | Tampil sebagai teks |  |  |

## Performa
| Indikator | Login (sebelum) | Login (sesudah) | Artikel (sebelum) | Artikel (sesudah) |
|---|---|---|---|---|
| Jumlah request | 3 | | 3 | |
| Transferred | 36,7 kB | | 495 kB | |
| Resources | 35,7 kB | | 494 kB | |
| Resource terbesar | favicon.ico 31,2 kB | | dokumen index 460 kB | |
| Request paling lambat | dokumen login 46 ms | | dokumen index 65 ms | |
| Finish | 142 ms | | 606 ms | |
| Skor Lighthouse | 100 | | 100 | |

Kondisi: Incognito, login sebagai user biasa, Disable cache, tanpa throttling, Lighthouse Desktop. Finish berubah antar percobaan (artikel 393 sampai 606 ms).

## Evaluasi usability
| Responden | U-01 | U-02 | U-03 | U-04 | U-05 | Waktu (detik) | Komentar |
|---|---|---|---|---|---|---|---|
| R1 | | | | | | | |
| R2 | | | | | | | |
| R3 | | | | | | | |

| Pernyataan (skala 1-5) | R1 | R2 | R3 | Rata-rata |
|---|---|---|---|---|
| Navigasi mudah dipahami | | | | |
| Label menu dan tombol jelas | | | | |
| Form mudah diisi dan memberi umpan balik | | | | |
| Tugas selesai tanpa banyak bantuan | | | | |
| Tampilan konsisten | | | | |
| Nyaman digunakan | | | | |

## Kesimpulan
Diisi setelah uji ulang dan usability selesai.

## Bukti (sebelum perbaikan)
![01_bug_query_tidak_valid](screenshots/p13/01_bug_query_tidak_valid.png)

![02_log_unknown_column](screenshots/p13/02_log_unknown_column.png)

![03_perbaikan_alter_table](screenshots/p13/03_perbaikan_alter_table.png)

![04_uji_ulang_pass](screenshots/p13/04_uji_ulang_pass.png)

![05_data_dummy_500](screenshots/p13/05_data_dummy_500.png)

![06_latihan_db_terbuka](screenshots/p13/06_latihan_db_terbuka.png)

![07_tambah_user_tanpa_login](screenshots/p13/07_tambah_user_tanpa_login.png)

![08_login_role_user](screenshots/p13/08_login_role_user.png)

![09_user_biasa_bisa_hapus](screenshots/p13/09_user_biasa_bisa_hapus.png)

![10_sebelum_network_login_ringkasan](screenshots/p13/10_sebelum_network_login_ringkasan.png)

![11_sebelum_network_artikel_ringkasan](screenshots/p13/11_sebelum_network_artikel_ringkasan.png)

![12_sebelum_network_login](screenshots/p13/12_sebelum_network_login.png)

![13_sebelum_network_artikel](screenshots/p13/13_sebelum_network_artikel.png)

![14_sebelum_lighthouse_artikel_skor](screenshots/p13/14_sebelum_lighthouse_artikel_skor.png)

![15_sebelum_lighthouse_login_skor](screenshots/p13/15_sebelum_lighthouse_login_skor.png)

![16_sebelum_lighthouse_login_insight](screenshots/p13/16_sebelum_lighthouse_login_insight.png)

![17_sebelum_lighthouse_artikel_insight](screenshots/p13/17_sebelum_lighthouse_artikel_insight.png)

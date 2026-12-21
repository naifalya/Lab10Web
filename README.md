# Praktikum 13: Testing, Debugging, Performa, dan Usability

**Nama:** Naifah Alya Kamilah  
**NIM:** 312510193  
**Kelas:** I251B  
**Mata Kuliah:** Pemrograman Web

Aplikasi Lab10Web (PHP OOP modular): autentikasi, CRUD artikel/barang/kategori, dan REST API.

## Perubahan
- Daftar artikel memakai pagination (10 data) dan pencarian judul AJAX dengan debounce (`api/artikel-list.php`, `assets/js/artikel-list.js`).
- File latihan (`latihan_db.php`, `tambah_user.php`, `test_koneksi.php`) dan folder internal diblokir lewat `.htaccess` (403).
- Hapus artikel dan barang hanya untuk admin, termasuk `DELETE` pada `api/artikel.php`. Ini memperbarui aturan akses di bagian sebelumnya.
- Tamu hanya melihat artikel terbit, dan tombol aksi disembunyikan sesuai hak akses.
- Detail error hanya ditulis ke log. Halaman login/registrasi dialihkan jika sudah login.

## Cara Menjalankan

1. Letakkan folder di `C:\xampp\htdocs\lab10_php_oop`, lalu jalankan Apache dan MySQL di XAMPP.
2. Di phpMyAdmin, jalankan `sql/setup.sql`, lalu `sql/praktikum11.sql`.
3. Sesuaikan `config.php` bila perlu (bawaan: `localhost`, user `root`, password kosong).
4. Buka `http://localhost/lab10_php_oop/`.

## Lingkungan pengujian
Windows, XAMPP (Apache 2.4.58, PHP 8.2.12, MariaDB), database `latihan_oop`, Chrome (Chromium 159) Incognito, localhost. Data uji: 500 artikel dummy.

## Temuan dan debugging
| No | Temuan | Dampak bagi pengguna | Penyebab | Prioritas | Perbaikan | Uji ulang |
|---|---|---|---|---|---|---|
| 1 | Daftar artikel fatal error | Daftar artikel tidak bisa dibuka | Kolom `kategori` belum ada | Tinggi | `ALTER TABLE artikel` | PASS |
| 2 | File latihan terbuka tanpa login | Orang tanpa login bisa menjalankan file database | Di luar router, tanpa pemeriksaan sesi | Tinggi | Blokir di `.htaccess` | PASS (403) |
| 3 | User biasa bisa menghapus artikel | Data bisa hilang oleh yang tidak berhak | Route hapus hanya memeriksa login | Tinggi | Hapus hanya admin | PASS |
| 4 | Detail error dan path server tampil | Struktur internal aplikasi terlihat | Exception tidak ditangani | Sedang | `display_errors` mati, pesan umum | PASS |
| 5 | Tombol aksi tampil untuk tamu | Tamu bingung melihat tombol yang tidak bisa dipakai | Tampilan tidak memeriksa hak akses | Sedang | Sembunyikan sesuai role | PASS |
| 6 | Daftar artikel 495 kB | Halaman memuat data lebih banyak dari kebutuhan | Semua data dimuat sekaligus | Sedang | Pagination AJAX | PASS |
| 7 | Halaman login terbuka saat sudah login | Pengguna bingung melihat form login lagi | Tidak ada pengalihan | Rendah | Dialihkan ke dashboard | PASS ([foto](screenshots/p13/temuan7.png)) |
| 8 | Tampilan dinilai membosankan | Kenyamanan memakai aplikasi berkurang | Desain sederhana | Rendah | Perkaya warna, jarak, dan hierarki visual | Belum diterapkan |

## Test case
| ID | Skenario | Hasil yang diharapkan | Hasil aktual | Status | Bukti |
|---|---|---|---|---|---|
| TC-01 | Login benar | Masuk ke dashboard | Dashboard User Uji tampil | PASS | [foto](screenshots/p13/TC-01_login_benar.png) |
| TC-02 | Password salah | Ditolak, pesan umum | Pesan umum tampil | PASS | [foto](screenshots/p13/TC-02_password_salah.png) |
| TC-03 | Dashboard tanpa login | Dialihkan ke login | Diminta login | PASS | [foto](screenshots/p13/TC-03_tanpa_login.png) |
| TC-04 | Logout, Back, muat ulang | Diminta login | Halaman login tampil | PASS | [foto](screenshots/p13/TC-04_logout_back.png) |
| TC-05 | Simpan form kosong | Validasi tampil | Peringatan pada kolom Judul | PASS | [foto](screenshots/p13/TC-05_validasi_form.png) |
| TC-06 | Tambah artikel | Tampil di daftar | Uji TC06 tampil | PASS | [foto](screenshots/p13/TC-06_tambah.png) |
| TC-07 | Ubah artikel | Perubahan tersimpan | Judul menjadi Uji TC07 | PASS | [foto](screenshots/p13/TC-07_ubah.png) |
| TC-08 | Admin menghapus artikel uji | Data terhapus | Pesan berhasil, data hilang | PASS | [foto](screenshots/p13/TC-08_admin_hapus.png) |
| TC-09 | API dengan ID valid | JSON berhasil | `success: true` | PASS | [foto](screenshots/p13/TC-09_api_berhasil.png) |
| TC-10 | API dengan ID tidak ada | Pesan error aman | Artikel tidak ditemukan | PASS | [foto](screenshots/p13/TC-10_api_404.png) |
| AJ-01 | Buka daftar | Maksimal 10 data | 10 data tampil | PASS | [foto](screenshots/p13/sesudah_U4_AJ-01_user_tanpa_hapus.png) |
| AJ-02 | Klik Berikutnya | Halaman 2 | Halaman 2 tampil | PASS | [foto](screenshots/p13/AJ-02_halaman_2.png) |
| AJ-03 | Klik Sebelumnya | Halaman sebelumnya | Kembali ke halaman 1 | PASS | [foto](screenshots/p13/AJ-03.png) |
| AJ-04 | Cari PHP | Hanya data cocok | 1 data cocok | PASS | [foto](screenshots/p13/AJ-04_cari_cocok.png) |
| AJ-05 | Cari zzzz | Data tidak ditemukan | Pesan tampil | PASS | [foto](screenshots/p13/AJ-05_tidak_ditemukan.png) |
| AJ-06 | Cari di halaman akhir | Mulai dari halaman 1 | Dari halaman 50, cari 49: halaman 1 dari 2 | PASS | [foto](screenshots/p13/AJ-06.png) |
| AJ-07 | Kosongkan pencarian | Semua data kembali | Semua data tampil lagi | PASS | [foto](screenshots/p13/AJ-07.png) |
| AJ-08 | Request gagal | Pesan gagal tampil | "Data gagal dimuat", halaman tidak rusak | PASS | [foto](screenshots/p13/AJ-08.png) |
| AJ-09 | page=999 | Halaman terakhir | current_page 50 dari 50 | PASS | [foto](screenshots/p13/AJ-09.png) |
| AJ-10 | Cari `%` | Dianggap karakter biasa | 0 data, % dianggap karakter biasa | PASS | [foto](screenshots/p13/AJ-10.png) |
| AJ-11 | Judul berisi tag HTML | Tampil sebagai teks | Tampil sebagai teks | PASS | [foto](screenshots/p13/AJ-11_html_sebagai_teks.png) |

AJ-01 sampai AJ-11 diuji di XAMPP. AJ-08 disimulasikan dengan mode Offline di DevTools. Kondisi sebelum untuk AJ-03, AJ-06, dan AJ-07 ada di lampiran.

## Cara kerja pagination dan pencarian

- **LIMIT/OFFSET:** server mengambil 10 artikel per halaman dengan OFFSET = (halaman - 1) x 10. Jumlah halaman dihitung dari `COUNT(*)`.
- **Fetch API:** `artikel-list.js` mengirim `q` dan `page` ke `api/artikel-list.php`, lalu memperbarui tabel dari respons JSON tanpa reload.
- **Debounce:** request dikirim 350 ms setelah pengguna berhenti mengetik, dan pencarian selalu mulai dari halaman 1.

## Performa
| Daftar artikel | Sebelum | Sesudah |
|---|---|---|
| Request | 3 | 5 |
| Transferred | 495 kB | 43,8 kB |
| Resources | 494 kB | 42,1 kB |
| Dokumen HTML | 460 kB | 2,7 kB |
| Resource terbesar | dokumen 460 kB | favicon.ico 31,2 kB |
| Request paling lambat | dokumen 65 ms | dokumen 37 ms |
| Finish | 393-606 ms | 166 ms |
| Lighthouse Performance | 100 | 99 ([foto](screenshots/p13/sesudah_lighthouse_skor.png)) |

Metrics sesudah: FCP 0,2 s, LCP 0,2 s, TBT 0 ms, CLS 0,047, Speed Index 0,2 s (metrics sebelum tidak dicatat).

| Halaman login (tidak diubah oleh optimasi) | Nilai |
|---|---|
| Request / Transferred / Finish | 3 / 36,7 kB / 142 ms |
| Resource terbesar / paling lambat | favicon.ico 31,2 kB / dokumen 46 ms |
| Lighthouse Performance | 100 |

Skor Lighthouse relatif setara (100 dan 99). Saat audit skor sesudah, data berjumlah 504 karena ada tambahan data uji. Transferred halaman artikel turun sekitar 91%. Jumlah request naik karena ada file JavaScript dan request data JSON.

## Evaluasi usability
Lima responden (R1-R5) mengerjakan U-01 sampai U-05 (login, cari daftar, tambah, ubah, logout).

| Responden | Berhasil | Penilaian keseluruhan (1-5) | Komentar |
|---|---|---|---|
| R1 | Ya, semua tugas | 5 | - |
| R2 | Ya, semua tugas | 5 | - |
| R3 | Ya, semua tugas | 5 | - |
| R4 | Ya, semua tugas | 4 | Tampilan membosankan |
| R5 | Ya, semua tugas | 5 | - |

Rata-rata 4,8 dari 5. Semua responden berhasil, dengan waktu total U-01 sampai U-05 berkisar 1-3 menit per responden (waktu per tugas tidak dicatat satu per satu). Penilaian diambil sebagai satu nilai keseluruhan, bukan per pernyataan. Hasil lima responden tidak mewakili seluruh pengguna.

## Kesimpulan
Fungsi utama yang diuji (autentikasi, CRUD artikel, API) lulus. Masalah prioritas tinggi sudah diperbaiki dan diuji ulang, dan pagination memperkecil transfer halaman daftar. Rekomendasi berikutnya: perbaiki tampilan, tambahkan pagination pada Demo API, dan perkecil favicon.

## Refleksi
1. Pengujian fungsional memeriksa hasil fitur (login, CRUD); nonfungsional memeriksa kualitas (performa, usability).
2. Membandingkan hasil diharapkan dengan aktual membuat status PASS/FAIL objektif.
3. Frontend dicek lewat Console, backend lewat log PHP, database dari pesan seperti `Unknown column`, API dari status dan respons di Network.
4. Detail error dapat membocorkan struktur folder dan database.
5. Ukuran transfer dan waktu muat, karena skor Lighthouse sudah 100 sebelum optimasi.
6. Tidak ada tugas yang gagal; satu-satunya keluhan adalah tampilan membosankan.
7. Pengujian ulang memastikan masalah selesai tanpa merusak fungsi lain.

## Lampiran
**01_bug_query_tidak_valid**

![01_bug_query_tidak_valid](screenshots/p13/01_bug_query_tidak_valid.png)

**02_log_unknown_column**

![02_log_unknown_column](screenshots/p13/02_log_unknown_column.png)

**03_perbaikan_alter_table**

![03_perbaikan_alter_table](screenshots/p13/03_perbaikan_alter_table.png)

**04_uji_ulang_pass**

![04_uji_ulang_pass](screenshots/p13/04_uji_ulang_pass.png)

**05_data_dummy_500**

![05_data_dummy_500](screenshots/p13/05_data_dummy_500.png)

**06_latihan_db_terbuka**

![06_latihan_db_terbuka](screenshots/p13/06_latihan_db_terbuka.png)

**07_tambah_user_tanpa_login**

![07_tambah_user_tanpa_login](screenshots/p13/07_tambah_user_tanpa_login.png)

**08_login_role_user**

![08_login_role_user](screenshots/p13/08_login_role_user.png)

**09_user_biasa_bisa_hapus**

![09_user_biasa_bisa_hapus](screenshots/p13/09_user_biasa_bisa_hapus.png)

**10_sebelum_network_login_ringkasan**

![10_sebelum_network_login_ringkasan](screenshots/p13/10_sebelum_network_login_ringkasan.png)

**11_sebelum_network_artikel_ringkasan**

![11_sebelum_network_artikel_ringkasan](screenshots/p13/11_sebelum_network_artikel_ringkasan.png)

**12_sebelum_network_login**

![12_sebelum_network_login](screenshots/p13/12_sebelum_network_login.png)

**13_sebelum_network_artikel**

![13_sebelum_network_artikel](screenshots/p13/13_sebelum_network_artikel.png)

**14_sebelum_lighthouse_artikel_skor**

![14_sebelum_lighthouse_artikel_skor](screenshots/p13/14_sebelum_lighthouse_artikel_skor.png)

**15_sebelum_lighthouse_login_skor**

![15_sebelum_lighthouse_login_skor](screenshots/p13/15_sebelum_lighthouse_login_skor.png)

**16_sebelum_lighthouse_login_insight**

![16_sebelum_lighthouse_login_insight](screenshots/p13/16_sebelum_lighthouse_login_insight.png)

**17_sebelum_lighthouse_artikel_insight**

![17_sebelum_lighthouse_artikel_insight](screenshots/p13/17_sebelum_lighthouse_artikel_insight.png)

**AJ-02_halaman_2**

![AJ-02_halaman_2](screenshots/p13/AJ-02_halaman_2.png)

**AJ-04_cari_cocok**

![AJ-04_cari_cocok](screenshots/p13/AJ-04_cari_cocok.png)

**AJ-05_tidak_ditemukan**

![AJ-05_tidak_ditemukan](screenshots/p13/AJ-05_tidak_ditemukan.png)

**AJ-11_html_sebagai_teks**

![AJ-11_html_sebagai_teks](screenshots/p13/AJ-11_html_sebagai_teks.png)

**AJ_network_headers**

![AJ_network_headers](screenshots/p13/AJ_network_headers.png)

**TC-01_login_benar**

![TC-01_login_benar](screenshots/p13/TC-01_login_benar.png)

**TC-02_password_salah**

![TC-02_password_salah](screenshots/p13/TC-02_password_salah.png)

**TC-03_tanpa_login**

![TC-03_tanpa_login](screenshots/p13/TC-03_tanpa_login.png)

**TC-04_logout_back**

![TC-04_logout_back](screenshots/p13/TC-04_logout_back.png)

**TC-05_validasi_form**

![TC-05_validasi_form](screenshots/p13/TC-05_validasi_form.png)

**TC-06_tambah**

![TC-06_tambah](screenshots/p13/TC-06_tambah.png)

**TC-07_ubah**

![TC-07_ubah](screenshots/p13/TC-07_ubah.png)

**TC-08_admin_hapus**

![TC-08_admin_hapus](screenshots/p13/TC-08_admin_hapus.png)

**TC-09_api_berhasil**

![TC-09_api_berhasil](screenshots/p13/TC-09_api_berhasil.png)

**TC-10_api_404**

![TC-10_api_404](screenshots/p13/TC-10_api_404.png)

**sesudah_P2_network_artikel**

![sesudah_P2_network_artikel](screenshots/p13/sesudah_P2_network_artikel.png)

**sesudah_P6_metrics_artikel**

![sesudah_P6_metrics_artikel](screenshots/p13/sesudah_P6_metrics_artikel.png)

**sesudah_T1_daftar_pagination_tamu**

![sesudah_T1_daftar_pagination_tamu](screenshots/p13/sesudah_T1_daftar_pagination_tamu.png)

**sesudah_T2_login_admin**

![sesudah_T2_login_admin](screenshots/p13/sesudah_T2_login_admin.png)

**sesudah_U1_latihan_db_403**

![sesudah_U1_latihan_db_403](screenshots/p13/sesudah_U1_latihan_db_403.png)

**sesudah_U2_tambah_user_403**

![sesudah_U2_tambah_user_403](screenshots/p13/sesudah_U2_tambah_user_403.png)

**sesudah_U4_AJ-01_user_tanpa_hapus**

![sesudah_U4_AJ-01_user_tanpa_hapus](screenshots/p13/sesudah_U4_AJ-01_user_tanpa_hapus.png)

**sesudah_U6_error_umum**

![sesudah_U6_error_umum](screenshots/p13/sesudah_U6_error_umum.png)

**AJ-03_sebelum**

![AJ-03_sebelum](screenshots/p13/AJ-03_sebelum.png)

**AJ-03**

![AJ-03](screenshots/p13/AJ-03.png)

**AJ-06_sebelum**

![AJ-06_sebelum](screenshots/p13/AJ-06_sebelum.png)

**AJ-06**

![AJ-06](screenshots/p13/AJ-06.png)

**AJ-07_sebelum**

![AJ-07_sebelum](screenshots/p13/AJ-07_sebelum.png)

**AJ-07**

![AJ-07](screenshots/p13/AJ-07.png)

**AJ-08**

![AJ-08](screenshots/p13/AJ-08.png)

**AJ-09**

![AJ-09](screenshots/p13/AJ-09.png)

**AJ-10**

![AJ-10](screenshots/p13/AJ-10.png)

**temuan7**

![temuan7](screenshots/p13/temuan7.png)

**sesudah_lighthouse_skor**

![sesudah_lighthouse_skor](screenshots/p13/sesudah_lighthouse_skor.png)

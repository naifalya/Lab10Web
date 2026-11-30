<?php
// helpers/functions.php
// Kumpulan function umum yang dipakai banyak halaman (disalin dari Praktikum 9,
// URL diubah menjadi path bersih untuk routing .htaccess + PATH_INFO).

const DAFTAR_KATEGORI = ['Komputer', 'Elektronik', 'Hand Phone'];

/* ---------- Tampilan dan format ---------- */

// Escaping teks sebelum ditampilkan ke HTML (mencegah XSS).
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 50): string
{
    if (mb_strlen($teks) <= $batas) {
        return $teks;
    }
    return mb_substr($teks, 0, $batas) . '...';
}

/* ---------- URL dan routing ---------- */

// Folder aplikasi relatif terhadap domain, misalnya /lab10_php_oop
function base_url(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    return rtrim($dir, '/');
}

// Membuat URL bersih: url('barang/ubah', ['id' => 3]) => /lab10_php_oop/barang/ubah?id=3
function url(string $path = '', array $params = []): string
{
    $url = base_url() . '/' . ltrim($path, '/');
    if ($params) {
        $url .= '?' . http_build_query($params);
    }
    return $url;
}

function asset(string $path): string
{
    return base_url() . '/assets/' . ltrim($path, '/');
}

function redirect(string $path, array $params = []): void
{
    header('Location: ' . url($path, $params));
    exit;
}

// Menu aktif: cocok jika modul sama
function is_active(string $current, string $modul): bool
{
    return $current === $modul || str_starts_with($current, $modul . '/');
}

/* ---------- Pesan sukses / gagal (flash message) ---------- */

function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilkanFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $kelas = $f['tipe'] === 'sukses' ? 'alert-sukses' : 'alert-gagal';
        echo '<div class="alert ' . $kelas . '">' . e($f['pesan']) . '</div>';
    }
}

/* ---------- Perlindungan CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/* ---------- Gambar barang ---------- */

// URL gambar. Data awal Praktikum 8 hanya berisi nama file, jadi diberi awalan gambar/.
function gambarUrl(?string $path): string
{
    $path = (string) $path;
    if ($path === '') {
        return '';
    }
    if (strpos($path, '/') === false) {
        $path = 'gambar/' . $path;
    }
    return base_url() . '/' . $path;
}

// Menyimpan gambar upload. Hasil: [path atau null, pesan error atau null]
function simpanGambar(array $file): array
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($error !== UPLOAD_ERR_OK) {
        return [null, 'Upload gambar gagal.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, 'Ukuran gambar maksimal 2 MB.'];
    }

    $info = @getimagesize($file['tmp_name']);
    $diizinkan = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    if ($info === false || !isset($diizinkan[$info['mime']])) {
        return [null, 'File harus berupa gambar JPG, PNG, GIF, atau WEBP.'];
    }

    $folder = dirname(__DIR__) . '/gambar';
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    $nama = 'brg_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $diizinkan[$info['mime']];
    if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $nama)) {
        return [null, 'Gambar tidak dapat disimpan.'];
    }
    return ['gambar/' . $nama, null];
}

/* ---------- Validasi form barang (dipakai modul tambah dan ubah) ---------- */

// Mengembalikan array error per field: ['nama' => 'pesan', ...]. Kosong jika valid.
function validasiBarang(array $in): array
{
    $err = [];
    if ($in['nama'] === '' || mb_strlen($in['nama']) > 50) {
        $err['nama'] = 'Nama barang wajib diisi (maksimal 50 karakter).';
    }
    if (!in_array($in['kategori'], DAFTAR_KATEGORI, true)) {
        $err['kategori'] = 'Kategori tidak valid.';
    }
    foreach (['harga_jual' => 'Harga jual', 'harga_beli' => 'Harga beli', 'stok' => 'Stok'] as $k => $label) {
        if (!ctype_digit($in[$k])) {
            $err[$k] = $label . ' harus berupa angka bulat (0 atau lebih).';
        }
    }
    return $err;
}

// Membangun objek Form barang dari nilai dan error saat ini.
function buatFormBarang(string $action, array $nilai, array $err, bool $ada_gambar_lama = false): Form
{
    $form = new Form($action, 'Simpan', true);
    $form->addRaw(csrf_field());
    $form->addField('nama', 'Nama Barang', 'text', [], ['value' => $nilai['nama'], 'error' => $err['nama'] ?? '']);
    $opsi = array_combine(DAFTAR_KATEGORI, DAFTAR_KATEGORI);
    $form->addField('kategori', 'Kategori', 'select', $opsi, ['value' => $nilai['kategori'], 'error' => $err['kategori'] ?? '']);
    $form->addField('harga_jual', 'Harga Jual', 'text', [], ['value' => $nilai['harga_jual'], 'error' => $err['harga_jual'] ?? '']);
    $form->addField('harga_beli', 'Harga Beli', 'text', [], ['value' => $nilai['harga_beli'], 'error' => $err['harga_beli'] ?? '']);
    $form->addField('stok', 'Stok', 'text', [], ['value' => $nilai['stok'], 'error' => $err['stok'] ?? '']);
    $form->addField('file_gambar', $ada_gambar_lama ? 'Ganti Gambar' : 'File Gambar', 'file', [], ['accept' => 'image/*', 'error' => $err['gambar'] ?? '']);
    return $form;
}

/* ---------- Form dan validasi kategori ---------- */

function validasiKategori(array $in): array
{
    $err = [];
    if ($in['nama'] === '' || mb_strlen($in['nama']) > 50) {
        $err['nama'] = 'Nama kategori wajib diisi (maksimal 50 karakter).';
    }
    if (mb_strlen($in['keterangan']) > 200) {
        $err['keterangan'] = 'Keterangan maksimal 200 karakter.';
    }
    return $err;
}

function buatFormKategori(string $action, array $nilai, array $err): Form
{
    $form = new Form($action, 'Simpan');
    $form->addRaw(csrf_field());
    $form->addField('nama', 'Nama Kategori', 'text', [], ['value' => $nilai['nama'], 'error' => $err['nama'] ?? '']);
    $form->addField('keterangan', 'Keterangan', 'textarea', [], ['value' => $nilai['keterangan'], 'error' => $err['keterangan'] ?? '']);
    return $form;
}

/* ---------- Form dan validasi artikel (Latihan Pengayaan B) ---------- */

const DAFTAR_KATEGORI_ARTIKEL = ['Berita', 'Tutorial', 'Opini'];
const DAFTAR_STATUS_ARTIKEL   = ['draft' => 'Draft', 'terbit' => 'Terbit'];
const DAFTAR_TAG_ARTIKEL      = ['PHP', 'OOP', 'MySQL', 'Web'];

// Mengambil input artikel dari $_POST. Checkbox tag selalu berupa array.
function inputArtikelDariPost(): array
{
    $tag = $_POST['tag'] ?? [];
    return [
        'judul'    => trim((string) ($_POST['judul'] ?? '')),
        'kategori' => (string) ($_POST['kategori'] ?? ''),
        'status'   => (string) ($_POST['status'] ?? ''),
        'tag'      => is_array($tag) ? array_values(array_filter($tag, 'is_string')) : [],
        'isi'      => trim((string) ($_POST['isi'] ?? '')),
    ];
}

// Hasil: array error per field. Kosong jika valid.
function validasiArtikel(array $in): array
{
    $err = [];
    if ($in['judul'] === '' || mb_strlen($in['judul']) > 200) {
        $err['judul'] = 'Judul wajib diisi (maksimal 200 karakter).';
    }
    if (!in_array($in['kategori'], DAFTAR_KATEGORI_ARTIKEL, true)) {
        $err['kategori'] = 'Kategori tidak valid.';
    }
    if (!array_key_exists($in['status'], DAFTAR_STATUS_ARTIKEL)) {
        $err['status'] = 'Status wajib dipilih.';
    }
    if (array_diff($in['tag'], DAFTAR_TAG_ARTIKEL)) {
        $err['tag'] = 'Ada tag yang tidak valid.';
    }
    if ($in['isi'] === '') {
        $err['isi'] = 'Isi artikel wajib diisi.';
    }
    return $err;
}

function buatFormArtikel(string $action, array $nilai, array $err): Form
{
    $form = new Form($action, 'Simpan');
    $form->addRaw(csrf_field());
    $form->addField('judul', 'Judul', 'text', [], ['value' => $nilai['judul'], 'required' => true, 'error' => $err['judul'] ?? '']);
    $form->addField('kategori', 'Kategori', 'select', array_combine(DAFTAR_KATEGORI_ARTIKEL, DAFTAR_KATEGORI_ARTIKEL),
        ['value' => $nilai['kategori'], 'error' => $err['kategori'] ?? '']);
    $form->addField('status', 'Status', 'radio', DAFTAR_STATUS_ARTIKEL,
        ['value' => $nilai['status'], 'required' => true, 'error' => $err['status'] ?? '']);
    $form->addField('tag', 'Tag', 'checkbox', array_combine(DAFTAR_TAG_ARTIKEL, DAFTAR_TAG_ARTIKEL),
        ['value' => $nilai['tag'], 'error' => $err['tag'] ?? '']);
    $form->addField('isi', 'Isi', 'textarea', [], ['value' => $nilai['isi'], 'required' => true, 'error' => $err['isi'] ?? '']);
    return $form;
}

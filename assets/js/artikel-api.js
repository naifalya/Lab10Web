const container = document.getElementById('daftar-artikel');
const form      = document.getElementById('form-artikel');
const pesan     = document.getElementById('pesan-api');
const API_URL   = container.dataset.api;
const CSRF      = container.dataset.csrf;

let sedangUbahId = null; 

async function panggilApi(url, opsi = {}) {
    const response = await fetch(url, opsi);
    let body = null;
    try {
        body = await response.json();
    } catch (e) {
        throw new Error('Respons server bukan JSON (HTTP ' + response.status + ')');
    }
    if (!response.ok || !body.success) {
        const detail = body.errors ? ' ' + Object.values(body.errors).join(' ') : '';
        throw new Error((body.message || 'HTTP ' + response.status) + detail);
    }
    return body;
}

function opsiTulis(method, payload) {
    const opsi = {
        method: method,
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF },
    };
    if (payload !== undefined) {
        opsi.body = JSON.stringify(payload);
    }
    return opsi;
}

function tampilPesan(teks, galat = false) {
    pesan.textContent = teks;
    pesan.className = galat ? 'alert alert-gagal' : 'alert alert-sukses';
}

function buatItem(artikel) {
    const item   = document.createElement('article');
    const judul  = document.createElement('h3');
    const meta   = document.createElement('p');
    const isi    = document.createElement('p');
    const aksi   = document.createElement('p');
    const ubah   = document.createElement('button');
    const hapus  = document.createElement('button');

    item.className = 'artikel-item';
    judul.textContent = artikel.judul;
    meta.className = 'artikel-meta';
    meta.textContent = artikel.kategori + ' | ' + artikel.status
        + (artikel.tag.length ? ' | ' + artikel.tag.join(', ') : '');
    isi.textContent = artikel.isi;

    ubah.type = 'button';
    ubah.textContent = 'Ubah';
    ubah.addEventListener('click', () => mulaiUbah(artikel));

    hapus.type = 'button';
    hapus.textContent = 'Hapus';
    hapus.className = 'tombol-hapus';
    hapus.addEventListener('click', () => hapusArtikel(artikel.id));

    if (container.dataset.ubah === '1') {
        aksi.append(ubah, ' ');
    }
    if (container.dataset.hapus === '1') {
        aksi.append(hapus);
    }
    item.append(judul, meta, isi, aksi);
    return item;
}

// GET
async function loadArtikel() {
    container.textContent = 'Memuat data...';
    try {
        const hasil = await panggilApi(API_URL);
        container.replaceChildren();
        if (hasil.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }
        hasil.data.forEach((artikel) => container.appendChild(buatItem(artikel)));
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function mulaiUbah(artikel) {
    sedangUbahId = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('kategori').value = artikel.kategori;
    document.getElementById('status').value = artikel.status;
    document.getElementById('isi').value = artikel.isi;
    document.getElementById('tombol-simpan').textContent = 'Perbarui Artikel';
    document.getElementById('tombol-batal').hidden = false;
    tampilPesan('Mengubah artikel #' + artikel.id + '. Klik Batal untuk kembali ke mode tambah.');
    form.scrollIntoView({ behavior: 'smooth' });
}

function akhiriUbah() {
    sedangUbahId = null;
    form.reset();
    document.getElementById('tombol-simpan').textContent = 'Simpan Artikel';
    document.getElementById('tombol-batal').hidden = true;
}

// POST (tambah) atau PATCH (ubah) 
form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const payload = {
        judul: document.getElementById('judul').value.trim(),
        kategori: document.getElementById('kategori').value,
        status: document.getElementById('status').value,
        isi: document.getElementById('isi').value.trim(),
    };
    tampilPesan('Mengirim data...');
    try {
        const hasil = sedangUbahId === null
            ? await panggilApi(API_URL, opsiTulis('POST', payload))
            : await panggilApi(API_URL + '?id=' + sedangUbahId, opsiTulis('PATCH', payload));
        tampilPesan(hasil.message);
        akhiriUbah();
        await loadArtikel();
    } catch (error) {
        tampilPesan('Gagal: ' + error.message, true);
    }
});

document.getElementById('tombol-batal').addEventListener('click', () => {
    akhiriUbah();
    tampilPesan('Mode ubah dibatalkan.');
});

// DELETE
async function hapusArtikel(id) {
    if (!window.confirm('Hapus artikel ini?')) {
        return;
    }
    try {
        const hasil = await panggilApi(API_URL + '?id=' + id, opsiTulis('DELETE'));
        tampilPesan(hasil.message);
        await loadArtikel();
    } catch (error) {
        tampilPesan('Gagal: ' + error.message, true);
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);

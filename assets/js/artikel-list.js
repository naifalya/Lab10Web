// Praktikum 13: pagination + pencarian dengan Fetch dan debounce.
const tabel = document.getElementById('tabel-artikel');
const isiTabel = tabel.querySelector('tbody');
const kataKunci = document.getElementById('keyword');
const navHalaman = document.getElementById('pagination');
const statusTeks = document.getElementById('status');
const opsi = tabel.dataset;

let timer = null;
let nomorRequest = 0;

async function muatArtikel(halaman = 1) {
    const nomor = ++nomorRequest;
    const params = new URLSearchParams({ q: kataKunci.value.trim(), page: String(halaman) });
    statusTeks.textContent = 'Memuat data...';

    try {
        const response = await fetch(`${opsi.api}?${params}`);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        const hasil = await response.json();
        if (!hasil.success) {
            throw new Error(hasil.message);
        }
        if (nomor !== nomorRequest) return; // respons lama diabaikan
        tampilkanData(hasil.data, hasil.pagination);
        tampilkanHalaman(hasil.pagination);
        statusTeks.textContent = `${hasil.pagination.total} data ditemukan.`;
    } catch (error) {
        if (nomor !== nomorRequest) return;
        isiTabel.replaceChildren();
        navHalaman.replaceChildren();
        statusTeks.textContent = 'Data gagal dimuat. Silakan coba lagi.';
        console.error(error);
    }
}

function sel(teks) {
    const td = document.createElement('td');
    td.textContent = teks; // textContent: data tidak pernah dijalankan sebagai HTML
    return td;
}

function input(nama, nilai) {
    const el = document.createElement('input');
    el.type = 'hidden';
    el.name = nama;
    el.value = nilai;
    return el;
}

function selAksi(artikel) {
    const td = sel('');
    td.className = 'aksi';

    const ubah = document.createElement('a');
    ubah.href = `${opsi.urlUbah}?id=${artikel.id}`;
    ubah.textContent = 'Ubah';
    td.append(ubah, ' ');

    if (opsi.hapus === '1') {
        const form = document.createElement('form');
        form.method = 'post';
        form.action = opsi.urlHapus;
        form.addEventListener('submit', (e) => {
            if (!window.confirm('Hapus artikel ini?')) e.preventDefault();
        });
        const tombol = document.createElement('button');
        tombol.type = 'submit';
        tombol.className = 'tombol-hapus';
        tombol.textContent = 'Hapus';
        form.append(input('csrf', opsi.csrf), input('id', artikel.id), tombol);
        td.append(form);
    }
    return td;
}

function tampilkanData(data, info) {
    isiTabel.replaceChildren();
    if (data.length === 0) {
        const tr = document.createElement('tr');
        const td = sel('Data tidak ditemukan.');
        td.colSpan = opsi.ubah === '1' ? 7 : 6;
        tr.append(td);
        isiTabel.append(tr);
        return;
    }
    const awal = (info.current_page - 1) * info.per_page;
    data.forEach((a, i) => {
        const tr = document.createElement('tr');
        tr.append(
            sel(awal + i + 1),
            sel(a.judul),
            sel(a.kategori),
            sel(a.status === 'terbit' ? 'Terbit' : 'Draft'),
            sel(a.tag.split(',').join(', ')),
            sel(a.created_at),
        );
        if (opsi.ubah === '1') tr.append(selAksi(a));
        isiTabel.append(tr);
    });
}

function tombolHalaman(teks, tujuan, mati) {
    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.className = 'tombol';
    tombol.textContent = teks;
    tombol.disabled = mati;
    tombol.addEventListener('click', () => muatArtikel(tujuan));
    return tombol;
}

function tampilkanHalaman(info) {
    navHalaman.replaceChildren();
    if (info.total_pages <= 1) return;
    const label = document.createElement('span');
    label.textContent = `Halaman ${info.current_page} dari ${info.total_pages}`;
    navHalaman.append(
        tombolHalaman('Sebelumnya', info.current_page - 1, info.current_page <= 1),
        label,
        tombolHalaman('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages),
    );
}

kataKunci.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => muatArtikel(1), 350); // kata kunci baru mulai dari halaman 1
});

muatArtikel(1);

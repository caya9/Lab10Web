const app = document.getElementById('artikel-app');
const API_URL = app.dataset.apiUrl;
const CSRF_TOKEN = app.dataset.csrf;

const container = document.getElementById('daftar-artikel');
const form = document.getElementById('form-artikel');
const pesan = document.getElementById('pesan-api');
const tombolSimpan = document.getElementById('tombol-simpan');
const tombolBatal = document.getElementById('tombol-batal');

let daftarArtikel = [];
let idDiedit = null;   // null = mode tambah, angka = mode ubah (PUT)

// Kirim request, kembalikan JSON, lempar Error jika status bukan 2xx
async function apiRequest(method, url, body) {
    const options = { method, headers: { 'Accept': 'application/json' } };

    if (body !== undefined) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
    }
    if (method !== 'GET') {
        options.headers['X-CSRF-Token'] = CSRF_TOKEN;
    }

    const response = await fetch(url, options);
    const result = await response.json().catch(() => null);

    if (!response.ok) {
        throw new Error((result && result.message) || `HTTP ${response.status}`);
    }
    if (!result || result.success !== true) {
        throw new Error((result && result.message) || 'Respons server tidak valid');
    }
    return result;
}

function tampilkanPesan(teks, jenis) {
    pesan.textContent = teks;
    pesan.className = jenis || '';   // class .ok / .gagal sudah ada di template
}

// GET: tampilkan daftar (loading, empty, error state)
async function loadArtikel() {
    container.textContent = 'Memuat data...';
    try {
        const result = await apiRequest('GET', API_URL);
        daftarArtikel = result.data;
        container.replaceChildren();

        if (daftarArtikel.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }
        daftarArtikel.forEach((a) => container.appendChild(buatKartuArtikel(a)));
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function buatKartuArtikel(artikel) {
    const item = document.createElement('article');
    item.className = 'kartu-artikel';

    const judul = document.createElement('h3');
    judul.textContent = artikel.judul;            // textContent: aman dari XSS

    const meta = document.createElement('small');
    meta.textContent = `${artikel.kategori} · ${artikel.status} · ${artikel.created_at}`;

    const isi = document.createElement('p');
    isi.textContent = artikel.isi;

    const aksi = document.createElement('div');

    const btnUbah = document.createElement('button');
    btnUbah.type = 'button';
    btnUbah.textContent = 'Ubah';
    btnUbah.addEventListener('click', () => mulaiUbah(artikel));

    const btnHapus = document.createElement('button');
    btnHapus.type = 'button';
    btnHapus.textContent = 'Hapus';
    btnHapus.addEventListener('click', () => hapusArtikel(artikel));

    aksi.append(btnUbah, ' ', btnHapus);
    item.append(judul, meta, isi, aksi);
    return item;
}

// POST (tambah) atau PUT (ubah) tanpa reload
form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        kategori: document.getElementById('kategori').value,
        status: document.getElementById('status').value,
        isi: document.getElementById('isi').value.trim()
    };

    const modeUbah = idDiedit !== null;
    tombolSimpan.disabled = true;
    tampilkanPesan('Mengirim data...');

    try {
        const result = modeUbah
            ? await apiRequest('PUT', `${API_URL}?id=${idDiedit}`, payload)
            : await apiRequest('POST', API_URL, payload);

        tampilkanPesan(result.message, 'ok');
        keluarModeUbah();
        await loadArtikel();
    } catch (error) {
        tampilkanPesan('Gagal: ' + error.message, 'gagal');
        console.error(error);
    } finally {
        tombolSimpan.disabled = false;
    }
});

// Pengayaan: mode ubah dan hapus
function mulaiUbah(artikel) {
    idDiedit = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('kategori').value = artikel.kategori;
    document.getElementById('status').value = artikel.status;
    document.getElementById('isi').value = artikel.isi;

    tombolSimpan.textContent = 'Perbarui Artikel';
    tombolBatal.hidden = false;
    tampilkanPesan(`Mengubah artikel #${artikel.id}`);
    form.scrollIntoView({ behavior: 'smooth' });
}

function keluarModeUbah() {
    idDiedit = null;
    form.reset();
    tombolSimpan.textContent = 'Simpan Artikel';
    tombolBatal.hidden = true;
}

tombolBatal.addEventListener('click', () => {
    keluarModeUbah();
    tampilkanPesan('');
});

async function hapusArtikel(artikel) {
    if (!confirm(`Hapus artikel "${artikel.judul}"?`)) return;
    tampilkanPesan('Menghapus data...');

    try {
        const result = await apiRequest('DELETE', `${API_URL}?id=${artikel.id}`);
        tampilkanPesan(result.message, 'ok');
        if (idDiedit === artikel.id) keluarModeUbah();
        await loadArtikel();
    } catch (error) {
        tampilkanPesan('Gagal: ' + error.message, 'gagal');
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);
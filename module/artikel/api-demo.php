<?php
// Token CSRF untuk request Fetch
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(16));
}
?>
<style>
    .kartu-artikel{background:#fff;border:1px solid #cbd5e1;border-radius:6px;padding:12px 16px;margin-bottom:12px;max-width:700px}
    .kartu-artikel h3{margin:0 0 4px}
    .kartu-artikel small{color:#64748b}
    #form-artikel{max-width:700px;margin-bottom:8px}
    #form-artikel label{display:block;margin-top:10px;font-weight:bold}
</style>

<div id="artikel-app"
     data-api-url="<?= htmlspecialchars(BASE_URL . "/api/artikel.php", ENT_QUOTES, "UTF-8") ?>"
     data-csrf="<?= htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8") ?>">

    <h2>Daftar Artikel dari API</h2>
    <p>
        Data diambil dengan Fetch dari <code><?= htmlspecialchars(BASE_URL) ?>/api/artikel.php</code>
        tanpa memuat ulang halaman.
        <?php if (!Auth::check()): ?>
            <br><strong>Anda belum login.</strong> Membaca data bisa, tetapi menyimpan, mengubah,
            dan menghapus data akan ditolak API dengan status 401.
            <a href="<?= BASE_URL ?>/auth/login">Login</a>
        <?php endif; ?>
    </p>

    <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>

    <h2>Tambah Artikel (tanpa reload)</h2>

    <form id="form-artikel">
        <label for="judul">Judul</label>
        <input type="text" id="judul" maxlength="150" required>

        <label for="kategori">Kategori</label>
        <select id="kategori">
            <option value="Teknologi">Teknologi</option>
            <option value="Pendidikan">Pendidikan</option>
            <option value="Lainnya" selected>Lainnya</option>
        </select>

        <label for="status">Status</label>
        <select id="status">
            <option value="draft" selected>Draft</option>
            <option value="publish">Publish</option>
        </select>

        <label for="isi">Isi</label>
        <textarea id="isi" rows="5" required></textarea>

        <p>
            <button type="submit" id="tombol-simpan">Simpan Artikel</button>
            <button type="button" id="tombol-batal" hidden>Batal</button>
        </p>
    </form>

    <p id="pesan-api" aria-live="polite"></p>
</div>

<script src="<?= BASE_URL ?>/assets/js/artikel-api.js" defer></script>
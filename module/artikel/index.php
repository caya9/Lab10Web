<?php
if (empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(16));

try {
    $db = new Database();
    $daftar = $db->getAllArtikel();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo '<div class="gagal">Data tidak dapat dimuat.</div>';
    return;
}
?>
<h2>Daftar Artikel</h2>
<p><a href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a></p>

<table class="data">
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr>
    <?php if (!$daftar): ?>
        <tr><td colspan="6">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($a["judul"]) ?></td>
        <td><?= htmlspecialchars($a["kategori"]) ?></td>
        <td><?= htmlspecialchars($a["status"]) ?></td>
        <td><?= htmlspecialchars($a["created_at"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
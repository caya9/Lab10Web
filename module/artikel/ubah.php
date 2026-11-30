<?php
require_once __DIR__ . "/_fields.php";

$id = (int)($_GET["id"] ?? 0);

try {
    $db = new Database();
    $artikel = $id > 0 ? $db->getArtikel($id) : null;
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo '<div class="gagal">Terjadi kesalahan pada server.</div>';
    return;
}

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}

$values = $artikel;     // nilai awal dari database
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$values, $errors] = artikelValidasi($_POST, $daftarKategori, $daftarStatus);

    if (!$errors) {
        try {
            if ($db->updateArtikel($id, $values)) {
                setFlash("ok", "Artikel berhasil diperbarui.");
                redirect("/artikel/index");
            }
            $errors["umum"] = "Artikel gagal diperbarui.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["umum"] = "Terjadi kesalahan pada server.";
        }
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if (isset($errors["umum"])): ?>
    <div class="gagal"><?= htmlspecialchars($errors["umum"]) ?></div>
<?php endif; ?>
<?php artikelForm("Perbarui", $daftarKategori, $daftarStatus, $values, $errors)->displayForm(); ?>
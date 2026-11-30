<?php
require_once __DIR__ . "/_fields.php";

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$values, $errors] = artikelValidasi($_POST, $daftarKategori, $daftarStatus);

    if (!$errors) {
        try {
            $db = new Database();
            if ($db->insertArtikel($values)) {
                setFlash("ok", "Artikel berhasil ditambahkan.");
                redirect("/artikel/index");
            }
            $errors["umum"] = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["umum"] = "Terjadi kesalahan pada server.";
        }
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if (isset($errors["umum"])): ?>
    <div class="gagal"><?= htmlspecialchars($errors["umum"]) ?></div>
<?php endif; ?>
<?php artikelForm("Simpan", $daftarKategori, $daftarStatus, $values, $errors)->displayForm(); ?>
<?php
$tokenOk = isset($_SESSION["csrf"], $_POST["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf"]);

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !$tokenOk) {
    http_response_code(405);
    echo "<h2>Permintaan tidak valid</h2>";
    return;
}

$id = (int)($_POST["id"] ?? 0);

try {
    $db = new Database();
    $ok = $id > 0 && $db->deleteArtikel($id);
    setFlash($ok ? "ok" : "gagal", $ok ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.");
} catch (Throwable $e) {
    error_log($e->getMessage());
    setFlash("gagal", "Terjadi kesalahan pada server.");
}
redirect("/artikel/index");
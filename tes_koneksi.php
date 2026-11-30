<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "<p>Koneksi database berhasil.</p>";

    // Uji insert
    echo $db->insertUser("Andi O'Brien", "andi" . rand(1, 999) . "@mail.com")
        ? "<p>Insert berhasil (tanda kutip aman).</p>"
        : "<p>Insert gagal.</p>";

    // Uji baca
    echo "<h3>Data users</h3><ul>";
    foreach ($db->getAllUsers() as $u) {
        echo "<li>" . $u["id"] . " - " . htmlspecialchars($u["nama"])
           . " (" . htmlspecialchars($u["email"]) . ")</li>";
    }
    echo "</ul>";

    // Uji delete (hapus user dengan id terbesar)
    $users = $db->getAllUsers();
    if ($users) {
        $id = (int)$users[0]["id"];
        echo $db->deleteUser($id) ? "<p>Delete id $id berhasil.</p>" : "<p>Delete gagal.</p>";
    }
    $db->close();
} catch (RuntimeException $e) {
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
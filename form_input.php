<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], ["value" => "Islam"]);                       // nilai default select
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], [
    "value" => "Cikarang, Jawa Barat"           // nilai default textarea
]);

$hasil = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasil = $_POST;
    unset($_POST["pass"]);          // password tidak dikembalikan ke form
    $form->setValues($_POST);       // pertahankan input
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Mahasiswa</title>
<style>
    body{font-family:Arial,sans-serif;margin:30px}
    td{padding:6px 10px;vertical-align:top}
    .hasil{background:#f1f5f9;padding:12px;margin-top:20px;border-radius:6px}
</style>
</head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

<?php if ($hasil !== null): ?>
<div class="hasil">
    <h3>Data yang diterima</h3>
    <ul>
    <?php foreach ($hasil as $k => $v): ?>
        <?php if ($k === "pass") continue; ?>
        <li><strong><?= htmlspecialchars($k) ?></strong>:
            <?= htmlspecialchars(is_array($v) ? implode(", ", $v) : $v, ENT_QUOTES, "UTF-8") ?>
        </li>
    <?php endforeach; ?>
        <li><strong>pass</strong>: (disembunyikan)</li>
    </ul>
</div>
<?php endif; ?>
</body>
</html>
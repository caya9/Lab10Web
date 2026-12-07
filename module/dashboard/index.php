<?php

$user = Auth::user();

?>

<h2>Dashboard</h2>

<h3>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>!
</h3>

<p>Login berhasil. Kamu sekarang sudah masuk ke sistem.</p>

<table class="data">

    <tr>
        <th>Informasi</th>
        <th>Data Pengguna</th>
    </tr>

    <tr>
        <td>Nama</td>
        <td>
            <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>
        </td>
    </tr>

    <tr>
        <td>Email</td>
        <td>
            <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
        </td>
    </tr>

    <tr>
        <td>Role</td>
        <td>
            <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
        </td>
    </tr>

</table>

<br>

<a href="<?= BASE_URL ?>/profil/index">Lihat Profil</a>

<br><br>

<a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>

<br><br>

<a href="<?= BASE_URL ?>/auth/logout">Logout</a>
<?php

$user = Auth::user();

?>

<h2>Halaman Admin</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Halaman ini hanya dapat diakses oleh pengguna dengan role admin.
</p>

<table class="data">

    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
    </tr>

    <tr>
        <td>
            <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>
        </td>

        <td>
            <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
        </td>

        <td>
            <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
        </td>
    </tr>

</table>
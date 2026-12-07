<?php

$pesan = "";
$jenisPesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama dan email yang valid wajib diisi.";
        $jenisPesan = "gagal";

    } elseif (strlen($password) < 8) {

        $pesan = "Password minimal 8 karakter.";
        $jenisPesan = "gagal";

    } elseif ($password !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak sama.";
        $jenisPesan = "gagal";

    } else {

        try {

            $db = new Database();

            if ($db->findUserByEmail($email)) {

                $pesan = "Email sudah terdaftar.";
                $jenisPesan = "gagal";

            } else {

                $hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $berhasil = $db->registerUser(
                    $nama,
                    $email,
                    $hash
                );

                if ($berhasil) {

                    $pesan = "Registrasi berhasil. Silakan login.";
                    $jenisPesan = "ok";

                } else {

                    $pesan = "Registrasi gagal.";
                    $jenisPesan = "gagal";
                }
            }

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $pesan = "Terjadi kesalahan pada proses registrasi.";
            $jenisPesan = "gagal";
        }
    }
}
?>

<h2>Registrasi Pengguna</h2>

<p>Silakan buat akun terlebih dahulu.</p>

<?php if ($pesan !== ""): ?>
    <div class="<?= $jenisPesan ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php endif; ?>

<form method="post">

    <p>
        <label>Nama Lengkap</label><br>
        <input type="text"
               name="nama"
               required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email"
               name="email"
               required>
    </p>

    <p>
        <label>Password</label><br>
        <input type="password"
               name="password"
               minlength="8"
               required>
    </p>

    <p>
        <label>Konfirmasi Password</label><br>
        <input type="password"
               name="konfirmasi"
               minlength="8"
               required>
    </p>

    <button type="submit">Daftar</button>

</form>

<p>
    Sudah punya akun?
    <a href="<?= BASE_URL ?>/auth/login">Login di sini</a>
</p>
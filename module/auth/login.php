<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {

        $db = new Database();

        $user = $db->findUserByEmail($email);

        if (
            $user &&
            password_verify(
                $password,
                $user["password_hash"]
            )
        ) {

            // Membuat session ID baru
            session_regenerate_id(true);

            // Menyimpan data pengguna ke session
            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];

            header(
                "Location: " .
                BASE_URL .
                "/dashboard/index"
            );

            exit;

        } else {

            $pesan = "Email atau password tidak sesuai.";
        }

    } catch (Throwable $e) {

        error_log($e->getMessage());

        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>

<h2>Login Pengguna</h2>

<p>Silakan login menggunakan akun yang sudah terdaftar.</p>

<?php if ($pesan !== ""): ?>

    <div class="gagal">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>

<?php endif; ?>

<form method="post">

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
               required>
    </p>

    <button type="submit">Login</button>

</form>

<p>
    Belum punya akun?
    <a href="<?= BASE_URL ?>/auth/register">
        Registrasi
    </a>
</p>
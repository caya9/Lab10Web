<nav>

    <?php if (Auth::check()): ?>

        <p>
            Halo,
            <?= htmlspecialchars(
                Auth::user()["nama"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>
        </p>

        <a href="<?= BASE_URL ?>/dashboard/index">
            Dashboard
        </a>

        <a href="<?= BASE_URL ?>/profil/index">
            Profil Pengguna
        </a>

        <a href="<?= BASE_URL ?>/artikel/index">
            Daftar Artikel
        </a>

        <a href="<?= BASE_URL ?>/artikel/api-demo">
            Demo API (Fetch)
        </a>

        <a href="<?= BASE_URL ?>/artikel/tambah">
            Tambah Artikel
        </a>

        <a href="<?= BASE_URL ?>/artikel/api-demo">
            Demo API (Fetch)
        </a>

        <?php if (Auth::user()["role"] === "admin"): ?>

            <a href="<?= BASE_URL ?>/admin/index">
                Halaman Admin
            </a>

        <?php endif; ?>

        <a href="<?= BASE_URL ?>/auth/logout">
            Logout
        </a>

    <?php else: ?>

        <a href="<?= BASE_URL ?>/auth/login">
            Login
        </a>

        <a href="<?= BASE_URL ?>/auth/register">
            Registrasi
        </a>

        <a href="<?= BASE_URL ?>/artikel/index">
            Daftar Artikel
        </a>

    <?php endif; ?>

</nav>
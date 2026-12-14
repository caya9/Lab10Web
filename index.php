<?php

ob_start();
session_start();

require_once __DIR__ . "/config.php";

define("BASE_URL", $config["base_url"]);

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Fungsi redirect
function redirect($path)
{
    header("Location: " . BASE_URL . $path);
    exit;
}

// Fungsi notifikasi
function setFlash($type, $msg)
{
    $_SESSION["flash"] = [
        "type" => $type,
        "msg" => $msg
    ];
}

// Mengambil alamat halaman
$path = $_SERVER["PATH_INFO"] ?? "";

if ($path === "") {
    $uri = parse_url(
        $_SERVER["REQUEST_URI"],
        PHP_URL_PATH
    );

    $path = substr($uri, strlen(BASE_URL));
}

$path = preg_replace(
    '#^/?index\.php#',
    '',
    $path
);

$segments = array_values(
    array_filter(
        explode("/", trim($path, "/"))
    )
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

// Daftar route yang diizinkan
$routes = [

    // Artikel
    "artikel/index" =>
        __DIR__ . "/module/artikel/index.php",

    "artikel/tambah" =>
        __DIR__ . "/module/artikel/tambah.php",

    "artikel/ubah" =>
        __DIR__ . "/module/artikel/ubah.php",

    "artikel/hapus" =>
        __DIR__ . "/module/artikel/hapus.php",
    
        // Demo REST API + Fetch (Praktikum 12)
    "artikel/api-demo" =>
        __DIR__ . "/module/artikel/api-demo.php",

    // Autentikasi
    "auth/register" =>
        __DIR__ . "/module/auth/register.php",

    "auth/login" =>
        __DIR__ . "/module/auth/login.php",

    "auth/logout" =>
        __DIR__ . "/module/auth/logout.php",

    // Dashboard
    "dashboard/index" =>
        __DIR__ . "/module/dashboard/index.php",

    // Profil
    "profil/index" =>
        __DIR__ . "/module/profil/index.php",

    // Admin
    "admin/index" =>
        __DIR__ . "/module/admin/index.php"
];

// Route yang hanya boleh diakses setelah login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus"
];

// Periksa login
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Periksa role admin
if ($routeKey === "admin/index") {
    Auth::requireRole("admin");
}

// Render template
include __DIR__ . "/template/header.php";

// Menampilkan notifikasi
if (!empty($_SESSION["flash"])) {

    $f = $_SESSION["flash"];

    unset($_SESSION["flash"]);

    echo '<div class="' .
        ($f["type"] === "ok" ? "ok" : "gagal") .
        '">';

    echo htmlspecialchars(
        $f["msg"],
        ENT_QUOTES,
        "UTF-8"
    );

    echo '</div>';
}

// Memanggil modul
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    http_response_code(404);

    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";

ob_end_flush();
?>
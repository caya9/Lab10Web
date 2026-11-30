<?php
ob_start();                       // agar redirect tetap bisa dilakukan setelah header HTML
session_start();

require_once __DIR__ . "/config.php";
define("BASE_URL", $config["base_url"]);
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

/* ---------- Helper ---------- */
function redirect($path)
{
    header("Location: " . BASE_URL . $path);
    exit;
}
function setFlash($type, $msg)
{
    $_SESSION["flash"] = ["type" => $type, "msg" => $msg];
}

/* ---------- Ambil path ---------- */
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {   // cadangan jika PATH_INFO tidak tersedia
    $uri  = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    $path = substr($uri, strlen(BASE_URL));
}
$path = preg_replace('#^/?index\.php#', '', $path);

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

/* ---------- Whitelist route ---------- */
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php"
];
$routeKey = $module . "/" . $page;

/* ---------- Render ---------- */
include __DIR__ . "/template/header.php";

if (!empty($_SESSION["flash"])) {
    $f = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    echo '<div class="' . ($f["type"] === "ok" ? "ok" : "gagal") . '">'
       . htmlspecialchars($f["msg"], ENT_QUOTES, "UTF-8") . '</div>';
}

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
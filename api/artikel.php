<?php
/**
 * REST API Artikel - Praktikum 12
 * GET    -> baca data             (publik)
 * POST   -> tambah data           (login + CSRF)
 * PUT    -> ganti seluruh data    (login + CSRF)
 * PATCH  -> ubah sebagian data    (login + CSRF)
 * DELETE -> hapus data            (login + role admin + CSRF)
 */

// Warning PHP tidak boleh tercetak karena akan merusak JSON
ini_set('display_errors', '0');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const METHOD_DIIZINKAN = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
const KATEGORI_VALID   = ['Teknologi', 'Pendidikan', 'Lainnya'];
const STATUS_VALID     = ['draft', 'publish'];
const ROLE_PENGHAPUS   = 'admin';

function kirimJson(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function kirimError(int $status, string $pesan, array $errors = []): void
{
    $payload = ['success' => false, 'message' => $pesan];
    if ($errors) {
        $payload['errors'] = $errors;
    }
    kirimJson($status, $payload);
}

// Autentikasi: balas 401 JSON (bukan redirect HTML)
function wajibLogin(): void
{
    if (!Auth::check()) {
        kirimError(401, 'Silakan login terlebih dahulu');
    }
}

// Otorisasi: 403 jika role tidak sesuai
function wajibRole(string $role): void
{
    if ((Auth::user()['role'] ?? '') !== $role) {
        kirimError(403, 'Anda tidak memiliki hak akses untuk operasi ini');
    }
}

// Perlindungan CSRF untuk request berbasis cookie session
function wajibCsrf(): void
{
    $dikirim = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $sesi    = $_SESSION['csrf'] ?? '';
    if ($sesi === '' || $dikirim === '' || !hash_equals($sesi, $dikirim)) {
        kirimError(403, 'Token CSRF tidak valid');
    }
}

function bacaBodyJson(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        kirimError(400, 'Body request harus berupa JSON yang valid');
    }
    return $data;
}

function ambilId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirimError(400, 'ID tidak valid');
    }
    return $id;
}

// Validasi server: hanya field yang dikirim yang divalidasi
function validasiArtikel(array $input, array $wajib): array
{
    $data = [];
    $err  = [];

    foreach (['judul', 'isi', 'kategori', 'status'] as $f) {
        if (array_key_exists($f, $input)) {
            $data[$f] = is_string($input[$f]) ? trim($input[$f]) : '';
        } elseif (in_array($f, $wajib, true)) {
            $err[$f] = ucfirst($f) . ' wajib diisi';
        }
    }

    if (isset($data['judul'])) {
        if ($data['judul'] === '') {
            $err['judul'] = 'Judul wajib diisi';
        } elseif (mb_strlen($data['judul']) > 150) {
            $err['judul'] = 'Judul maksimal 150 karakter';
        }
    }
    if (isset($data['isi']) && $data['isi'] === '') {
        $err['isi'] = 'Isi wajib diisi';
    }
    if (isset($data['kategori']) && !in_array($data['kategori'], KATEGORI_VALID, true)) {
        $err['kategori'] = 'Kategori tidak valid';
    }
    if (isset($data['status']) && !in_array($data['status'], STATUS_VALID, true)) {
        $err['status'] = 'Status tidak valid';
    }
    return [$data, $err];
}

try {
    $method = $_SERVER['REQUEST_METHOD'];

    // Method tidak didukung -> 405
    if (!in_array($method, METHOD_DIIZINKAN, true)) {
        header('Allow: ' . implode(', ', METHOD_DIIZINKAN));
        kirimError(405, 'Method tidak diizinkan');
    }

    // Session hanya untuk operasi tulis
    if ($method !== 'GET' && session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Urutan: 401 -> 403 (role) -> 403 (CSRF)
    if ($method !== 'GET') {
        wajibLogin();
        if ($method === 'DELETE') {
            wajibRole(ROLE_PENGHAPUS);
        }
        wajibCsrf();
    }

    $db = new Database();

    switch ($method) {

        case 'GET':
            if (isset($_GET['id'])) {
                $artikel = $db->getArtikel(ambilId());
                if (!$artikel) {
                    kirimError(404, 'Artikel tidak ditemukan');
                }
                kirimJson(200, ['success' => true, 'data' => $artikel]);
            }
            kirimJson(200, ['success' => true, 'data' => $db->getAllArtikelDetail()]);
            break;

        case 'POST':
            [$data, $err] = validasiArtikel(bacaBodyJson(), ['judul', 'isi']);
            if ($err) {
                $pesanErr = (isset($err['judul']) || isset($err['isi']))
                    ? 'Judul dan isi wajib diisi'
                    : 'Data tidak valid';
                kirimError(400, $pesanErr, $err);
            }
            $data['kategori'] = $data['kategori'] ?? 'Lainnya';
            $data['status']   = $data['status'] ?? 'draft';

            if (!$db->insertArtikel($data)) {
                kirimError(500, 'Gagal menyimpan artikel');
            }
            kirimJson(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => $db->lastInsertId()
            ]);
            break;

        case 'PUT':   // ganti seluruh resource, semua field wajib
            $id = ambilId();
            [$data, $err] = validasiArtikel(bacaBodyJson(), ['judul', 'kategori', 'status', 'isi']);
            if ($err) {
                kirimError(400, 'Semua field wajib diisi dengan benar untuk PUT', $err);
            }
            if (!$db->getArtikel($id)) {
                kirimError(404, 'Artikel tidak ditemukan');
            }
            if (!$db->updateArtikel($id, $data)) {
                kirimError(500, 'Gagal memperbarui artikel');
            }
            kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
            break;

        case 'PATCH': // ubah sebagian field
            $id = ambilId();
            [$data, $err] = validasiArtikel(bacaBodyJson(), []);
            if (!$data && !$err) {
                kirimError(400, 'Tidak ada field yang diubah');
            }
            if ($err) {
                kirimError(400, 'Data tidak valid', $err);
            }
            $lama = $db->getArtikel($id);
            if (!$lama) {
                kirimError(404, 'Artikel tidak ditemukan');
            }
            $baru = array_merge([
                'judul'    => $lama['judul'],
                'kategori' => $lama['kategori'],
                'status'   => $lama['status'],
                'isi'      => $lama['isi']
            ], $data);
            if (!$db->updateArtikel($id, $baru)) {
                kirimError(500, 'Gagal memperbarui artikel');
            }
            kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil diubah sebagian']);
            break;

        case 'DELETE':
            $id = ambilId();
            $terhapus = $db->deleteArtikelAffected($id);
            if ($terhapus === false) {
                kirimError(500, 'Gagal menghapus artikel');
            }
            if ($terhapus === 0) {
                kirimError(404, 'Artikel tidak ditemukan');
            }
            kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
            break;
    }

} catch (Throwable $e) {
    // Detail hanya ke log server, client menerima pesan umum
    error_log($e->getMessage());
    kirimError(500, 'Terjadi kesalahan pada server');
}
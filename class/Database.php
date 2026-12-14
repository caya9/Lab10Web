<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';   // menghasilkan variabel $config

        mysqli_report(MYSQLI_REPORT_OFF);     // error ditangani manual
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /* ---------- Helper umum (prepared statement) ---------- */

    private function prepare($sql, $types, $params)
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            throw new RuntimeException("Query tidak valid.");
        }
        if ($types !== "") $stmt->bind_param($types, ...$params);
        return $stmt;
    }

    /** SELECT → array of rows */
    public function select($sql, $types = "", $params = [])
    {
        $stmt = $this->prepare($sql, $types, $params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** INSERT/UPDATE/DELETE → true/false */
    public function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->prepare($sql, $types, $params);
        $ok = $stmt->execute();
        if (!$ok) error_log($stmt->error);
        $stmt->close();
        return $ok;
    }

    public function query($sql)          // hanya untuk SQL tetap tanpa input pengguna
    {
        return $this->conn->query($sql);
    }

    /* ---------- Tabel users ---------- */

    public function getAllUsers()
    {
        return $this->select("SELECT id, nama, email FROM users ORDER BY id DESC");
    }

    public function insertUser($nama, $email)
    {
        return $this->execute(
            "INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]
        );
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", "i", [$id]);
    }

    /* ---------- Tabel artikel ---------- */

    public function getAllArtikel()
    {
        return $this->select(
            "SELECT id, judul, kategori, status, created_at FROM artikel ORDER BY id DESC"
        );
    }

    public function getArtikel($id)
    {
        $rows = $this->select(
            "SELECT id, judul, kategori, status, isi FROM artikel WHERE id = ?", "i", [$id]
        );
        return $rows[0] ?? null;
    }

    public function insertArtikel(array $d)
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori, status, isi) VALUES (?, ?, ?, ?)",
            "ssss", [$d["judul"], $d["kategori"], $d["status"], $d["isi"]]
        );
    }

    public function updateArtikel($id, array $d)
    {
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori = ?, status = ?, isi = ? WHERE id = ?",
            "ssssi", [$d["judul"], $d["kategori"], $d["status"], $d["isi"], $id]
        );
    }

    public function deleteArtikel($id)
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", "i", [$id]);
    }

        /* ---------- Tambahan Praktikum 12 (dipakai oleh api/artikel.php) ---------- */

    /** Semua artikel lengkap dengan kolom isi (untuk respons JSON) */
    public function getAllArtikelDetail()
    {
        return $this->select(
            "SELECT id, judul, kategori, status, isi, created_at FROM artikel ORDER BY id DESC"
        );
    }

    /** ID baris terakhir yang di-INSERT pada koneksi ini */
    public function lastInsertId()
    {
        return (int)$this->conn->insert_id;
    }

    /**
     * DELETE artikel dan mengembalikan jumlah baris yang terpengaruh.
     * 0 = ID tidak ditemukan, false = query gagal.
     */
    public function deleteArtikelAffected($id)
    {
        $stmt = $this->prepare("DELETE FROM artikel WHERE id = ?", "i", [$id]);
        if (!$stmt->execute()) {
            error_log($stmt->error);
            $stmt->close();
            return false;
        }
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n;
    }

    public function close()
    {
        $this->conn->close();
    }

    public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users
         WHERE email = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc() ?: null;
}

public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO users
        (nama, email, password_hash, role)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $nama,
        $email,
        $passwordHash,
        $role
    );

    return $stmt->execute();
}

}
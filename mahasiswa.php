<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "<p>NIM: " . htmlspecialchars($this->nim) . "<br>"
           . "Nama: " . htmlspecialchars($this->nama) . "<br>"
           . "Program Studi: " . htmlspecialchars($this->programStudi) . "</p>";
    }
}

$m1 = new Mahasiswa("312510001", "Andi Pratama", "Teknik Informatika");
$m2 = new Mahasiswa("312510002", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("312510003", "Citra Lestari", "Teknik Informatika");

echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

// Bukti independen: hanya $m2 yang diubah
$m2->ubahProgramStudi("Teknik Elektro");

echo "<h3>Setelah \$m2 diubah (m1 dan m3 tetap)</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = $harga;
        $this->stok  = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru > 0) $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "<p>Kode: " . htmlspecialchars($this->kode) . "<br>"
           . "Nama: " . htmlspecialchars($this->nama) . "<br>"
           . "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>"
           . "Stok: " . (int)$this->stok . "</p>";
    }
}

echo "<h3>Sebelum perubahan</h3>";
$p = new Produk("P001", "Keyboard Mekanik", 450000, 10);
$p->tampilkanInfo();

$p->ubahHarga(425000);
$p->tambahStok(5);

echo "<h3>Sesudah ubahHarga(425000) dan tambahStok(5)</h3>";
$p->tampilkanInfo();

// Bukti visibility private: baris berikut akan error jika dibuka komentarnya
// echo $p->harga;
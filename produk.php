<?php
// Pengayaan A - class Produk
class Produk
{
    private $kode, $nama, $harga, $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, $harga);
        $this->stok = max(0, $stok);
    }

    public function ubahHarga($harga)
    {
        if ($harga >= 0) $this->harga = $harga;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "<p>" . htmlspecialchars("$this->kode - $this->nama")
            . "<br>Harga: Rp " . number_format($this->harga, 0, ',', '.')
            . "<br>Stok: " . (int) $this->stok . "</p>";
    }
}

$p = new Produk("BK-01", "Modul PHP OOP", 95000, 15);
echo "<h3>Awal</h3>";
$p->tampilkanInfo();
$p->ubahHarga(90000);
$p->tambahStok(10);
echo "<h3>Setelah ubahHarga(90000) dan tambahStok(10)</h3>";
$p->tampilkanInfo();

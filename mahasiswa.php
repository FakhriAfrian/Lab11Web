<?php
// Latihan 1 - Class dan Object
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

    public function ubahProgramStudi($baru)
    {
        $this->programStudi = $baru;
    }

    public function tampilkanData()
    {
        echo "<p>NIM: " . htmlspecialchars($this->nim)
            . "<br>Nama: " . htmlspecialchars($this->nama)
            . "<br>Program Studi: " . htmlspecialchars($this->programStudi) . "</p>";
    }
}

$m1 = new Mahasiswa("312410074", "Fakhri Afrian", "Teknik Informatika");
$m2 = new Mahasiswa("CONTOH-002", "Mahasiswa Contoh Dua", "Sistem Informasi");
$m3 = new Mahasiswa("CONTOH-003", "Mahasiswa Contoh Tiga", "Teknik Industri");

echo "<h3>Sebelum perubahan</h3>";
foreach ([$m1, $m2, $m3] as $m) $m->tampilkanData();

$m2->ubahProgramStudi("Teknik Informatika"); // hanya object ke-2

echo "<h3>Setelah program studi object ke-2 diubah</h3>";
foreach ([$m1, $m2, $m3] as $m) $m->tampilkanData();

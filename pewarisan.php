<?php
// Pertemuan 12 - inheritance, overriding, konstanta, parent::, self::, destructor
class Mawar
{
    const HABITAT = "semak-semak";
    protected $warna;

    public function __construct($warna)
    {
        $this->warna = $warna;
    }

    public function info()
    {
        return "Mawar " . $this->warna . ", tumbuh di " . self::HABITAT . ", berduri, harum";
    }
}

class MawarPutih extends Mawar
{
    public function __construct()
    {
        parent::__construct("putih");
    }

    public function info() // overriding
    {
        return parent::info() . " (child class MawarPutih)";
    }

    public function __destruct()
    {
        echo "<p>Object MawarPutih dimusnahkan.</p>";
    }
}

$merah = new Mawar("merah");
$putih = new MawarPutih();
echo "<p>" . $merah->info() . "</p>";
echo "<p>" . $putih->info() . "</p>";
echo "<p>Konstanta lewat class: " . Mawar::HABITAT . "</p>";
unset($putih);
echo "<p>Baris setelah unset().</p>";

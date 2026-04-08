<?php
require_once 'User.php';
require_once 'CetakLaporan.php';

class Dosen extends User implements CetakLaporan {
    private $nidn;

    public function __construct($nama, $id, $nidn) {
        parent::__construct($nama, $id);
        $this->nidn = $nidn;
    }

    public function cetak() {
        echo "<div class='dosen-box'>";
        echo "<h3>PROFIL DOSEN PENGAMPU</h3>";
        echo "Nama: " . $this->nama . "<br>";
        echo "NIDN: " . $this->nidn;
        echo "</div>";
    }
}
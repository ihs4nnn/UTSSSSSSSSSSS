<?php
require_once 'User.php';
require_once 'CetakLaporan.php';

class Mahasiswa extends User implements CetakLaporan {
    private $nilaiMatkul = [];

    public function inputNilai($matkul, $nilai) {
        $this->nilaiMatkul[$matkul] = $nilai;
    }

    public function hitungIPK() {
        if (count($this->nilaiMatkul) == 0) return 0;
        $totalBobot = 0;
        foreach ($this->nilaiMatkul as $nilai) {
            if ($nilai >= 80) $totalBobot += 4;
            elseif ($nilai >= 70) $totalBobot += 3;
            elseif ($nilai >= 60) $totalBobot += 2;
            else $totalBobot += 1;
        }
        return $totalBobot / count($this->nilaiMatkul);
    }

    public function cetak() {
        echo "<div style='margin-bottom: 20px;'>";
        echo "<p><strong>Nama:</strong> " . $this->nama . "</p>";
        echo "<p><strong>NIM:</strong> " . $this->id . "</p>";
        echo "</div>";

        echo "<table>
                <thead>
                    <tr>
                        <th style='text-align:left'>MATA KULIAH</th>
                        <th style='text-align:center'>NILAI</th>
                    </tr>
                </thead>
                <tbody>";
        
        foreach ($this->nilaiMatkul as $mk => $n) {
            echo "<tr>
                    <td>$mk</td>
                    <td style='text-align:center'>$n</td>
                  </tr>";
        }

        echo "</tbody>
            </table>";

        echo "<div style='margin-top:25px; padding:15px; background:#e0e7ff; color:#4338ca; border-radius:12px; display:inline-block; font-weight:700;'>";
        echo "IPK AKHIR: " . number_format($this->hitungIPK(), 2);
        echo "</div>";
    }
}
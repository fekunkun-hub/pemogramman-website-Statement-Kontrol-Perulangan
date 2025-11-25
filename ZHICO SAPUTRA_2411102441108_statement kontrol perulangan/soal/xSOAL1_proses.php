<?php
$saldo = $_POST['saldo_awal'];
$bulan = $_POST['bulan'];

for ($i = 1; $i <= $bulan; $i++) {

    if ($saldo < 1100000) {
        $bunga = 0.03; // 3%
    } else {
        $bunga = 0.04; // 4%
    }

    $saldo = $saldo + ($saldo * $bunga / 12);

    $saldo = $saldo - 9000;
}

echo "<h2>Hasil Perhitungan</h2>";
echo "Saldo awal: Rp " . number_format($_POST['saldo_awal'], 0, ',', '.') . "<br>";
echo "Lama menabung: $bulan bulan<br>";
echo "<br><b>Saldo akhir: Rp " . number_format($saldo, 0, ',', '.') . "</b>";
?>
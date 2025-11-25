<?php
$N = $_POST['nilaiN'];
$total = 0;

for ($x = 1; $x <= $N; $x++) {
    for ($y = 1; $y <= $N; $y++) {
        for ($z = 1; $z <= $N; $z++) {

            if ($x + $y + $z == $N) {
                echo "x = $x, y = $y, z = $z<br>";
                $total++;
            }

        }
    }
}

echo "<br><b>Jumlah penyelesaian : $total</b>";
?>
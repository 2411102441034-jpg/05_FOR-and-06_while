<form method="post" action="">
    Saldo awal: <input type="number" name="saldo" required><br><br>
    Lama menabung (bulan): <input type="number" name="bulan" required><br><br>
    <input type="submit" name="hitung" value="Hitung Saldo Akhir">
</form>
<?php
if (isset($_POST['hitung'])) {
    $saldo = $_POST['saldo'];
    $bulan = $_POST['bulan'];

    for ($i = 1; $i <= $bulan; $i++) {

        // potong admin dulu
        $saldo = $saldo - 9000;

        // cek bunga berdasarkan saldo terakhir
        if ($saldo < 1100000) {
            $bunga = 0.03 * $saldo;   // 3%
        } else {
            $bunga = 0.04 * $saldo;   // 4%
        }

        // tambahkan bunga
        $saldo = $saldo + $bunga;
    }

    echo "Saldo akhir setelah $bulan bulan adalah: Rp " . number_format($saldo, 0, ',', '.');
}
?>

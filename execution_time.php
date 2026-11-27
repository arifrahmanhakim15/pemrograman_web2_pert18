
<?php

$mode = $_GET['mode'] ?? 'normal';

if ($mode == 'error') {

    // Membatasi waktu eksekusi menjadi 2 detik
    set_time_limit(2);

    echo "<h2>Simulasi Maximum Execution Time</h2>";
    echo "Program sedang berjalan...";

    // Membuat proses berjalan selama 5 detik
    sleep(5);

    echo "Program selesai.";

} elseif ($mode == 'fix') {

    // Memperpanjang waktu eksekusi menjadi 10 detik
    set_time_limit(10);

    echo "<h2>Solusi Maximum Execution Time</h2>";
    echo "Program sedang berjalan...";

    sleep(3);

    echo "<br>Program berhasil diselesaikan.";

} else {

    echo "<h2>Praktik Maximum Execution Time</h2>";

    echo "<p>Pilih pengujian berikut:</p>";

    echo '<a href="?mode=error">1. Simulasi Error</a><br><br>';

    echo '<a href="?mode=fix">2. Simulasi Perbaikan</a>';

}

?>

<br><br>
<a href="index.php">Kembali ke halaman utama</a>
</body>
</html>

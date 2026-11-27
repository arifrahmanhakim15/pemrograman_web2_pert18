
<?php

// Memanggil file yang berisi function
include "function.php";

// Menggunakan function jumlah()
$hasil = jumlah(9, 10);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Undefined Function</title>
</head>
<body>

    <h2>Praktik Undefined Function</h2>

    <p>Angka pertama: 9</p>
    <p>Angka kedua: 10</p>
    <p>Hasil penjumlahan: <?= $hasil ?></p>

    <a href="index.php">Kembali ke halaman utama</a>

</body>
</html>

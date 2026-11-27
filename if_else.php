
<?php
$a = 5;

if ($a > 0) {
    $status = "A lebih besar dari 0";
} elseif ($a < 0) {
    $status = "A lebih kecil dari 0";
} else {
    $status = "A sama dengan 0";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktik IF ELSE</title>
</head>
<body>

    <h2>Praktik Error Handling IF ELSE</h2>

    <p>Nilai A: <?= $a ?></p>
    <p>Hasil: <?= $status ?></p>

    <a href="index.php">Kembali ke halaman utama</a>

</body>
</html>

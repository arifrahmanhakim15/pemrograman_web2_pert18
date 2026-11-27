
<?php

// CONTOH 1: Undefined Variable
echo "<h3>1. Undefined Variable</h3>";

// Variabel belum didefinisikan
if (!isset($a)) {
    echo "Variabel \$a belum didefinisikan.<br>";
}

// Solusi: mendefinisikan variabel terlebih dahulu
$a = 10;

if ($a > 0) {
    echo "Setelah diperbaiki: Nilai A lebih dari 0.<br>";
}


// CONTOH 2: Undefined Index
echo "<h3>2. Undefined Index</h3>";

// Memeriksa apakah parameter GET tersedia
if (isset($_GET['test'])) {
    echo "Nilai parameter test: " . htmlspecialchars($_GET['test']);
} else {
    echo "Parameter test belum tersedia.";
}

?>

<br><br>
<a href="index.php">Kembali ke halaman utama</a>
</body>
</html>

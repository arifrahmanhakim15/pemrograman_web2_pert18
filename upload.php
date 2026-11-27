
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_FILES["file_upload"])) {

        $file = $_FILES["file_upload"];

        if ($file["error"] === UPLOAD_ERR_OK) {

            $folder = "uploads/";

            // Membuat folder jika belum tersedia
            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $namaFile = basename($file["name"]);
            $tujuan = $folder . $namaFile;

            if (move_uploaded_file($file["tmp_name"], $tujuan)) {
                $pesan = "File berhasil diupload!";
            } else {
                $pesan = "File gagal dipindahkan.";
            }

        } elseif ($file["error"] === UPLOAD_ERR_INI_SIZE ||
                  $file["error"] === UPLOAD_ERR_FORM_SIZE) {

            $pesan = "Ukuran file melebihi batas maksimum upload PHP.";

        } else {
            $pesan = "Terjadi kesalahan saat upload. Kode: " . $file["error"];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktik Upload File</title>
</head>
<body>

    <h2>Praktik Error Handling Upload File</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Pilih File:</label>
        <input type="file" name="file_upload" required>

        <br><br>

        <button type="submit">Upload File</button>

    </form>

    <?php if ($pesan != ""): ?>
        <p><strong><?= htmlspecialchars($pesan) ?></strong></p>
    <?php endif; ?>

    <br>
    <a href="index.php">Kembali ke halaman utama</a>

</body>
</html>


<?php
$pageTitle = "Praktik Error Handling PHP";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        h1 {
            color: #263445;
        }

        .menu {
            background: white;
            padding: 20px;
            margin-bottom: 12px;
            border-radius: 8px;
            box-shadow: 0 2px 5px #ddd;
        }

        a {
            color: #1769aa;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h1><?= $pageTitle ?></h1>

    <p>
        Praktik Pemrograman Web 2 - Pertemuan 18
        <br>
        Materi: Error Handling 3
    </p>

    <div class="menu">
        <a href="if_else.php">1. Kesalahan IF ELSE</a>
    </div>

    <div class="menu">
        <a href="undefined_function.php">2. Undefined Function</a>
    </div>

    <div class="menu">
        <a href="undefined_variable.php">3. Undefined Variable dan Index</a>
    </div>

    <div class="menu">
        <a href="execution_time.php">4. Maximum Execution Time</a>
    </div>

    <div class="menu">
        <a href="upload.php">5. Upload File</a>
    </div> 

    <div class="menu">
        <a href="kurung_kurawal.php">6. Kesalahan Kurung Kurawal</a>
    </div>

</div>

</body>
</html>

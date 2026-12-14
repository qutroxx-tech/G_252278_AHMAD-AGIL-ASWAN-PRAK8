<?php
if (!defined("NAMA_APLIKASI")) {
    define("NAMA_APLIKASI", "Perpus Mini");
}

$peran = $_SESSION["peran"] ?? "";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($judulHalaman) ?> - <?= NAMA_APLIKASI ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="navbar">

        <a class="brand" href="index.php">
            <?= NAMA_APLIKASI ?>
        </a>

        <nav class="menu">

            <a href="index.php">Katalog</a>

            <?php if ($peran === "admin"): ?>
                <a href="tambah.php">Tambah Buku</a>
                <a href="aktivitas.php">Aktivitas</a>
            <?php endif; ?>

            <span class="akun">
                <?= htmlspecialchars($_SESSION["nama"] ?? "") ?>
            </span>

            <a href="logout.php">Keluar</a>

        </nav>

    </header>
<?php
// auth.php - penjaga halaman yang membutuhkan login
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

// Memeriksa hak akses berdasarkan peran
function butuhPeran($peran)
{
    if (!isset($_SESSION["peran"]) || $_SESSION["peran"] !== $peran) {
        http_response_code(403);
        exit("403 - Akses Ditolak. Kamu tidak memiliki izin untuk membuka halaman ini.");
    }
}

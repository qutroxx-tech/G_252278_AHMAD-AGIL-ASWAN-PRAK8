<?php
require __DIR__ . "/koneksi.php";

$pesan = "";

// Ambil username terakhir dari cookie
$user = $_COOKIE["terakhir_masuk"] ?? "";

if (isset($_POST["masuk"])) {
    $user = trim($_POST["user"] ?? "");
    $sandi = $_POST["sandi"] ?? "";

    if ($user === "" || $sandi === "") {
        $pesan = "Nama pengguna dan kata sandi wajib diisi.";
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id, nama, sandi, peran FROM pengguna WHERE username = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $user);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $baris = mysqli_fetch_assoc($hasil);

        if ($baris && password_verify($sandi, $baris["sandi"])) {

            // Simpan username terakhir selama 30 hari
            setcookie("terakhir_masuk", $user, [
                "expires" => time() + (30 * 24 * 60 * 60),
                "path" => "/",
                "httponly" => true,
                "samesite" => "Lax"
            ]);

            session_start();
            session_regenerate_id(true);

            $_SESSION["id"] = $baris["id"];
            $_SESSION["nama"] = $baris["nama"];
            $_SESSION["peran"] = $baris["peran"];

            header("Location: index.php");
            exit;
        }

        $pesan = "Nama pengguna atau kata sandi salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Perpus Mini</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="layar-masuk">
    <main class="kartu-masuk">
        <h1>Masuk ke Perpus Mini</h1>
        <p class="ringkas">Gunakan akun terdaftar untuk mengelola katalog.</p>

        <?php if ($pesan !== ""): ?>
            <p class="pesan-error">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="post" action="login.php" class="form-vertikal">
            <p>
                <label for="user">Nama pengguna</label>
                <input type="text" id="user" name="user" value="<?= htmlspecialchars($user) ?>" autocomplete="username"
                    required>
            </p>

            <p>
                <label for="sandi">Kata sandi</label>
                <input type="password" id="sandi" name="sandi" autocomplete="current-password" required>
            </p>

            <button type="submit" name="masuk">Masuk</button>
        </form>
    </main>
</body>

</html>
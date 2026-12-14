<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

// Membatasi halaman khusus ADMIN
butuhPeran("admin");

$judulHalaman = "Log Aktivitas";

// Mengambil data log aktivitas dan pengguna
$query = mysqli_query($koneksi, "
    SELECT
        l.id,
        l.pengguna_id,
        l.aksi,
        l.keterangan,
        l.waktu,
        p.nama,
        p.username
    FROM log_aktivitas AS l
    LEFT JOIN pengguna AS p
        ON l.pengguna_id = p.id
    ORDER BY l.id DESC
");

// Memeriksa kesalahan query
if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judulHalaman) ?> - Perpus Mini</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        .kembali {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #263445;
            color: white;
        }

        tr:nth-child(even) {
            background: #f5f5f5;
        }

        .kosong {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Log Aktivitas Pengguna</h2>

        <p>Halaman ini menampilkan riwayat aktivitas pengguna Perpus Mini.</p>

        <a href="index.php" class="kembali">
            ← Kembali ke Katalog
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Aksi</th>
                    <th>Keterangan</th>
                    <th>Waktu</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($query)): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($data['nama'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['username'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['aksi']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['keterangan']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['waktu']) ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="kosong">
                            Belum ada aktivitas yang tercatat.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</body>

</html>
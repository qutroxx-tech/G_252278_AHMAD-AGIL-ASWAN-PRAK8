
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$pesan = "";

$kategori = [];
$buku = [];
$ringkasan = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih);
    $ringkasan = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
}

require __DIR__ . "/partials/header.php";
?>

<main class="konten">
    <h1><?= htmlspecialchars($judulHalaman) ?></h1>

    <p class="ringkas">
        Menampilkan <?= count($buku) ?> judul
        <?php if ($kategoriTerpilih > 0 && isset($kategori[$kategoriTerpilih])): ?>
            pada kategori <?= htmlspecialchars($kategori[$kategoriTerpilih]) ?>
        <?php else: ?>
            dari seluruh kategori
        <?php endif; ?>
    </p>

    <?php if ($pesan !== ""): ?>
        <p class="pesan-error"><?= htmlspecialchars($pesan) ?></p>
    <?php elseif (count($buku) === 0): ?>
        <p class="ringkas">Belum ada buku pada kategori ini.</p>
    <?php else: ?>
        <table class="tabel-data">
            <caption>Koleksi <?= NAMA_APLIKASI ?></caption>
            <thead>
                <tr>
                    <th scope="col">Judul</th>
                    <th scope="col">Penulis</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Tahun</th>
                    <th scope="col">Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($buku as $b): ?>
                    <tr>
                        <td class="judul-buku"><?= htmlspecialchars($b["judul"]) ?></td>
                        <td><?= htmlspecialchars($b["penulis"]) ?></td>
                        <td><?= htmlspecialchars($b["kategori"]) ?></td>
                        <td><?= $b["tahun"] ?></td>
                        <td><?= $b["stok"] ?> &middot; <?= labelStok((int) $b["stok"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
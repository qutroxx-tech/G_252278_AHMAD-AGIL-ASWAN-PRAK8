<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$pesan = "";

// Periksa peran pengguna
$isAdmin = ($_SESSION["peran"] ?? "") === "admin";

$teksStatus = [
    "tambah" => "Buku berhasil ditambahkan.",
    "ubah" => "Data buku berhasil diperbarui.",
    "hapus" => "Data buku berhasil dihapus.",
    "token" => "Sesi formulir tidak sah. Silakan coba lagi.",
    "tidak-ada" => "Buku yang diminta tidak ditemukan."
];

$status = $_GET["status"] ?? "";
$pesanStatus = $teksStatus[$status] ?? "";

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
        Selamat datang, <?= htmlspecialchars($_SESSION["nama"]) ?>.
        Peran: <?= $isAdmin ? "ADMIN" : "USER" ?>
    </p>

    <?php if ($isAdmin): ?>
        <p>
            <a href="tambah.php">+ Tambah Buku</a>
        </p>
    <?php endif; ?>

    <p class="ringkas">
        Menampilkan <?= count($buku) ?> judul
        <?php if ($kategoriTerpilih > 0 && isset($kategori[$kategoriTerpilih])): ?>
            pada kategori <?= htmlspecialchars($kategori[$kategoriTerpilih]) ?>
        <?php else: ?>
            dari seluruh kategori
        <?php endif; ?>
    </p>

    <?php if ($pesanStatus !== ""): ?>
        <p class="pesan-sukses">
            <?= htmlspecialchars($pesanStatus) ?>
        </p>
    <?php endif; ?>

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

                    <?php if ($isAdmin): ?>
                        <th scope="col">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($buku as $b): ?>
                    <tr>
                        <td class="judul-buku">
                            <?= htmlspecialchars($b["judul"]) ?>
                        </td>

                        <td><?= htmlspecialchars($b["penulis"]) ?></td>
                        <td><?= htmlspecialchars($b["kategori"]) ?></td>
                        <td><?= $b["tahun"] ?></td>

                        <td>
                            <?= $b["stok"] ?> &middot;
                            <?= labelStok((int) $b["stok"]) ?>
                        </td>

                        <?php if ($isAdmin): ?>
                            <td>
                                <a href="ubah.php?id=<?= (int) $b["id"] ?>">
                                    Ubah
                                </a>

                                <form action="hapus.php" method="post" style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                    <input type="hidden" name="id" value="<?= (int) $b["id"] ?>">

                                    <input type="hidden" name="token" value="<?= htmlspecialchars(tokenCsrf()) ?>">

                                    <button type="submit" class="tombol-hapus">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
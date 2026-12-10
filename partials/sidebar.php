<aside class="panel-samping">
    <h2>Ringkasan Koleksi</h2>
    <p>Jumlah judul: <?= (int) $ringkasan["judul"] ?></p>
    <p>Total stok: <?= (int) $ringkasan["stok"] ?></p>

    <h2>Kategori</h2>
    <ul>
        <?php foreach ($kategori as $id => $nama): ?>
            <li>
                <a href="index.php?kategori=<?= (int) $id ?>">
                    <?= htmlspecialchars($nama) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="index.php">Semua kategori</a>
</aside>
<?php
$kunci = $kunci ?? "";
$kategori = $kategori ?? [];
$ringkas = $ringkas ?? ["judul" => 0, "stok" => 0];
$kategoriTerpilih = $kategoriTerpilih ?? 0;
?>

<aside class="sidebar">

    <h2>Cari buku</h2>

    <form action="index.php" method="get" class="form-cari">

        <label for="cari">Judul atau penulis</label>

        <input
            type="text"
            id="cari"
            name="cari"
            value="<?= htmlspecialchars($kunci) ?>"
        >

        <button type="submit">Cari</button>

    </form>

    <h2>Kategori</h2>

    <ul>

        <li>
            <a
                class="<?= $kategoriTerpilih === 0 ? 'aktif' : '' ?>"
                href="index.php"
            >
                Semua kategori
            </a>
        </li>

        <?php foreach ($kategori as $id => $nama): ?>

            <li>
                <a
                    class="<?= $kategoriTerpilih === (int) $id ? 'aktif' : '' ?>"
                    href="index.php?kategori=<?= (int) $id ?>"
                >
                    <?= htmlspecialchars($nama) ?>
                </a>
            </li>

        <?php endforeach; ?>

    </ul>

    <h2>Ringkasan</h2>

    <ul class="ringkasan">

        <li>
            Judul terdaftar
            <strong><?= $ringkas["judul"] ?></strong>
        </li>

        <li>
            Total stok
            <strong><?= $ringkas["stok"] ?></strong>
        </li>

    </ul>

</aside>

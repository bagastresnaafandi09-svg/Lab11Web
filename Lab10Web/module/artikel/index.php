<?php
require_once __DIR__ . '/../../class/Database.php';
$db = new Database();
$articles = $db->getAllArticles();
?>
<h2>Daftar Artikel</h2>
<p>Berikut data artikel yang tersimpan di database.</p>
<a class="btn" href="/Lab10Web/artikel/tambah">+ Tambah Artikel</a>

<?php if (isset($_GET["pesan"])): ?>
    <div class="alert"><?= htmlspecialchars($_GET["pesan"], ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr><th>No.</th><th>Judul</th><th>Kategori</th><th>Isi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$articles): ?>
        <tr><td colspan="5">Belum ada data artikel.</td></tr>
    <?php else: ?>
        <?php foreach ($articles as $i => $article): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($article["kategori"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= nl2br(htmlspecialchars($article["isi"], ENT_QUOTES, "UTF-8")) ?></td>
            <td class="actions">
                <a class="btn btn-secondary" href="/Lab10Web/artikel/ubah?id=<?= (int)$article["id"] ?>">Ubah</a>
                <a class="btn btn-danger" href="/Lab10Web/artikel/hapus?id=<?= (int)$article["id"] ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<?php
require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$db = new Database();
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$article = $id ? $db->getArticle($id) : null;

if (!$article) {
    echo "<h2>Artikel tidak ditemukan.</h2><a href='/Lab10Web/artikel/index'>Kembali</a>";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $kategori === "" || $isi === "") {
        $pesan = "Semua field wajib diisi.";
    } else {
        try {
            $db->updateArticle($id, $judul, $kategori, $isi);
            header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Artikel berhasil diubah."));
            exit;
        } catch (Throwable $e) {
            $pesan = "Gagal mengubah artikel.";
        }
    }
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $_POST["judul"] ?? $article["judul"]);
$form->addField("kategori", "Kategori", "select", [
    "Pemrograman" => "Pemrograman",
    "Teknologi" => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Umum" => "Umum"
], true, $_POST["kategori"] ?? $article["kategori"]);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $_POST["isi"] ?? $article["isi"]);
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan): ?><div class="alert"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="/Lab10Web/artikel/index">Kembali ke daftar artikel</a></p>

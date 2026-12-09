<?php
require_once __DIR__ . '/../../class/Database.php';

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id) {
    try {
        $db = new Database();
        $db->deleteArticle($id);
        header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Artikel berhasil dihapus."));
        exit;
    } catch (Throwable $e) {
        header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Gagal menghapus artikel."));
        exit;
    }
}

header("Location: /Lab10Web/artikel/index");
exit;

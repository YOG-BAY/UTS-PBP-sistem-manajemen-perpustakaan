
<?php

require_once 'classes/Perpustakaan.php';

$perpustakaan = new Perpustakaan();

$id = $_GET['id'] ?? null;

if ($id !== null) {
    if ($perpustakaan->hapus($id)) {
        header("Location: index.php");
        exit;
    }
}

echo "Data buku gagal dihapus!";

?>

<?php

require_once __DIR__ . "/database.php";

$buku = new Buku();
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : null;

if ($aksi == "tambah" && isset($_POST['submit'])) {
    $data = [
        'judul' => trim($_POST['judul']),
        'penulis' => trim($_POST['penulis']),
        'edisi' => trim($_POST['edisi']),
        'stok' => (int)$_POST['stok']
    ];

    if ($buku->addBuku($data)) {
        echo "<script>
            alert('Data buku berhasil disimpan');
            window.location.href='index.php';
        </script>";
    }
} else if ($aksi == "ubah" && isset($_POST['update'])) {
    $id = $_POST['id'];

    $data = [
        'judul'   => trim($_POST['judul']),
        'penulis' => trim($_POST['penulis']),
        'edisi'   => trim($_POST['edisi']),
        'stok'    => (int)$_POST['stok']
    ];

    if ($buku->updateBuku($id, $data)) {
        echo "<script>
            alert('Data buku berhasil diperbarui');
            window.location.href='index.php';
        </script>";
    }
} else if ($aksi == "hapus" && isset($_POST['id'])) {
    $id = $_POST['id'];

    $buku->deleteBuku($id);

    echo "<script>
        alert('Data buku berhasil dihapus');
        window.location.href='index.php';
    </script>";
} else {
    echo "<script>
        alert('Proses tidak valid');
        window.location.href='index.php';
    </script>";
}
?>
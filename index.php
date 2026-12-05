
<?php

require_once 'classes/Perpustakaan.php';

$perpustakaan = new Perpustakaan();

$dataBuku = $perpustakaan->tampil();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Perpustakaan</title>

    <style>
        
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 30px;
    color: #1e293b;
}

.container {
    max-width: 1100px;
    margin: 30px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h1 {
    color: #1e3a8a;
    margin-bottom: 10px;
}

p {
    color: #64748b;
}

.tombol {
    display: inline-block;
    padding: 11px 18px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    margin: 15px 0;
}

.tombol:hover {
    background: #1d4ed8;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th {
    background: #1e3a8a;
    color: white;
    padding: 14px;
}

td {
    padding: 13px;
    border-bottom: 1px solid #e2e8f0;
}

tr:hover {
    background: #eff6ff;
}

td a {
    color: #2563eb;
    text-decoration: none;
    font-weight: bold;
}

td a:hover {
    text-decoration: underline;
}

    </style>
</head>

<body>

<div class="container">

    <h1>Sistem Manajemen Perpustakaan</h1>

    <p>Aplikasi Pengelolaan Data Buku</p>

    <a href="tambah.php" class="tombol">+ Tambah Buku</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>

        <?php foreach ($dataBuku as $buku): ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($buku['judul']); ?></td>
            <td><?= htmlspecialchars($buku['penulis']); ?></td>
            <td><?= htmlspecialchars($buku['penerbit']); ?></td>
            <td><?= htmlspecialchars($buku['tahun_terbit']); ?></td>
            <td><?= htmlspecialchars($buku['kategori']); ?></td>
            <td>
    <a href="edit.php?id=<?= $buku['id']; ?>">Edit</a>

    |

    <a href="hapus.php?id=<?= $buku['id']; ?>"
       onclick="return confirm('Yakin ingin menghapus buku ini?')">
       Hapus
    </a>
</td>
        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>

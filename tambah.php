
<?php

require_once 'classes/Perpustakaan.php';

$perpustakaan = new Perpustakaan();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        'judul' => $_POST['judul'],
        'penulis' => $_POST['penulis'],
        'penerbit' => $_POST['penerbit'],
        'tahun_terbit' => $_POST['tahun_terbit'],
        'kategori' => $_POST['kategori']
    ];

    if ($perpustakaan->tambah($data)) {
        header("Location: index.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Perpustakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #1e3a8a;
            text-align: center;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            color: #2563eb;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>

<body>

<h2>Tambah Data Buku</h2>

<form method="POST">

    <label>Judul Buku</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Penulis</label><br>
    <input type="text" name="penulis" required><br><br>

    <label>Penerbit</label><br>
    <input type="text" name="penerbit" required><br><br>

    <label>Tahun Terbit</label><br>
    <input type="number" name="tahun_terbit"
           min="1901" max="2155" required><br><br>

    <label>Kategori</label><br>
    <input type="text" name="kategori" required><br><br>

    <button type="submit">Simpan Buku</button>

    <a href="index.php">Kembali</a>

</form>

</body>
</html>

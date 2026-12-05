
<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../interfaces/CrudInterface.php';

class Perpustakaan extends Database implements CrudInterface {

    public function tambah($data) {
        $sql = "INSERT INTO buku
                (judul, penulis, penerbit, tahun_terbit, kategori)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['judul'],
            $data['penulis'],
            $data['penerbit'],
            $data['tahun_terbit'],
            $data['kategori']
        ]);
    }

    public function tampil() {
        $sql = "SELECT * FROM buku ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cari($id) {
        $sql = "SELECT * FROM buku WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ubah($id, $data) {
        $sql = "UPDATE buku SET
                judul = ?,
                penulis = ?,
                penerbit = ?,
                tahun_terbit = ?,
                kategori = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['judul'],
            $data['penulis'],
            $data['penerbit'],
            $data['tahun_terbit'],
            $data['kategori'],
            $id
        ]);
    }

    public function hapus($id) {
        $sql = "DELETE FROM buku WHERE id = ?";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([$id]);
    }
}

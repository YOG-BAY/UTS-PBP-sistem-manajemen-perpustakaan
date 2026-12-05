
<?php

class Buku {

    private $id;
    private $judul;
    private $penulis;
    private $penerbit;
    private $tahun_terbit;
    private $kategori;

    // Constructor
    public function __construct(
        $id = null,
        $judul = "",
        $penulis = "",
        $penerbit = "",
        $tahun_terbit = "",
        $kategori = ""
    ) {
        $this->id = $id;
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->penerbit = $penerbit;
        $this->tahun_terbit = $tahun_terbit;
        $this->kategori = $kategori;
    }

    // Getter
    public function getId() {
        return $this->id;
    }

    public function getJudul() {
        return $this->judul;
    }

    public function getPenulis() {
        return $this->penulis;
    }

    public function getPenerbit() {
        return $this->penerbit;
    }

    public function getTahunTerbit() {
        return $this->tahun_terbit;
    }

    public function getKategori() {
        return $this->kategori;
    }

    // Setter
    public function setJudul($judul) {
        $this->judul = $judul;
    }

    public function setPenulis($penulis) {
        $this->penulis = $penulis;
    }

    public function setPenerbit($penerbit) {
        $this->penerbit = $penerbit;
    }

    public function setTahunTerbit($tahun) {
        $this->tahun_terbit = $tahun;
    }

    public function setKategori($kategori) {
        $this->kategori = $kategori;
    }
}

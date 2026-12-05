
<?php

interface CrudInterface {

    public function tambah($data);

    public function tampil();

    public function cari($id);

    public function ubah($id, $data);

    public function hapus($id);
}

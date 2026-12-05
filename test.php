
<?php

require_once 'config/Database.php';

$db = new Database();

if ($db->getConnection()) {
    echo "Koneksi Database Berhasil!";
}

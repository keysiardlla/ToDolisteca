<?php
// koneksi.php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // isi apabila ada password
$DB_NAME = 'todolist';

$koneksi = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($koneksi->connect_errno) {
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}
$koneksi->set_charset('utf8mb4');

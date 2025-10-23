<?php
// tambah_list.php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        header('Location: index.php');
        exit;
    }

    $stmt = $koneksi->prepare("INSERT INTO lists (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->close();
}

header('Location: index.php');
exit;

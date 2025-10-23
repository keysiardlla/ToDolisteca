<?php
// selesai_task.php
include 'koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$list_id = isset($_GET['list_id']) ? (int)$_GET['list_id'] : null;
if ($id) {
    $stmt = $koneksi->prepare("UPDATE tasks SET status = 'Selesai' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: index.php' . ($list_id ? '?list_id='.$list_id : ''));
exit;

<?php
// tambah_task.php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $list_id = (int)($_POST['list_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $priority = $_POST['priority'] ?? 'Sedang';
    $due_date = $_POST['due_date'] ?? null;
    if ($title === '' || $list_id <= 0) {
        header('Location: index.php?list_id=' . $list_id);
        exit;
    }

    $stmt = $koneksi->prepare("INSERT INTO tasks (list_id, title, priority, due_date) VALUES (?, ?, ?, ?)");
    // If due_date is empty, pass NULL
    $due_date_param = $due_date ?: null;
    $stmt->bind_param("isss", $list_id, $title, $priority, $due_date_param);
    $stmt->execute();
    $stmt->close();
}
header('Location: index.php?list_id=' . $list_id);
exit;

<?php
include 'koneksi.php';

// Ambil ID task dan ID list
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$list_id = isset($_GET['list_id']) ? (int)$_GET['list_id'] : 0;

// Jika form disubmit (update data)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $list_id = (int)$_POST['list_id'];
    $title = trim($_POST['title']);
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'] ?: null;
    $status = $_POST['status'];

    if ($title !== '') {
        $stmt = $koneksi->prepare("UPDATE tasks SET title=?, priority=?, due_date=?, status=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $priority, $due_date, $status, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php?list_id=$list_id");
    exit;
}

// Jika belum submit, ambil data task untuk diedit
$stmt = $koneksi->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$task) {
    header("Location: index.php?list_id=$list_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Tugas</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #b8e1ff, #e0f2ff);
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      background: white;
      width: 90%;
      max-width: 600px;
      padding: 30px 40px;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    h2 {
      text-align: center;
      color: #004aad;
      margin-bottom: 25px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    label {
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
    }
    input[type="text"],
    input[type="date"],
    select {
      padding: 12px 14px;
      border-radius: 10px;
      border: 2px solid #cce0ff;
      font-size: 1.05em;
      transition: all 0.2s ease;
    }
    input:focus, select:focus {
      border-color: #004aad;
      box-shadow: 0 0 6px rgba(0,74,173,0.3);
      outline: none;
    }
    button {
      background: linear-gradient(135deg, #004aad, #007aff);
      color: white;
      font-weight: 600;
      padding: 14px;
      border: none;
      border-radius: 10px;
      font-size: 1.1em;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: linear-gradient(135deg, #0068ff, #0091ff);
      transform: scale(1.05);
    }
    a {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #004aad;
      font-weight: 600;
    }
    a:hover {
      text-decoration: underline;
      color: #0076ff;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit Tugas</h2>
    <form method="POST">
      <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
      <input type="hidden" name="list_id" value="<?php echo $list_id; ?>">

      <label>Judul Tugas:</label>
      <input type="text" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required>

      <label>Prioritas:</label>
      <select name="priority">
        <option value="Rendah" <?php if($task['priority']=='Rendah') echo 'selected'; ?>>Rendah</option>
        <option value="Sedang" <?php if($task['priority']=='Sedang') echo 'selected'; ?>>Sedang</option>
        <option value="Tinggi" <?php if($task['priority']=='Tinggi') echo 'selected'; ?>>Tinggi</option>
      </select>

      <label>Tanggal Jatuh Tempo:</label>
      <input type="date" name="due_date" value="<?php echo $task['due_date']; ?>">

      <label>Status:</label>
      <select name="status">
        <option value="Belum" <?php if($task['status']=='Belum') echo 'selected'; ?>>Belum</option>
        <option value="Selesai" <?php if($task['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
      </select>

      <button type="submit">💾 Simpan Perubahan</button>
    </form>

    <p><a href="index.php?list_id=<?php echo $list_id; ?>">← Kembali ke Daftar</a></p>
  </div>
</body>
</html>

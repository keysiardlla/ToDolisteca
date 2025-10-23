<?php
// index.php
include 'koneksi.php';

// Pilih list aktif (jika ada)
$active_list_id = isset($_GET['list_id']) ? (int)$_GET['list_id'] : null;

// Ambil semua lists
$stmt = $koneksi->prepare("SELECT id, name, created_at FROM lists ORDER BY created_at DESC");
$stmt->execute();
$result_lists = $stmt->get_result();
$lists = $result_lists->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Jika ada list aktif, ambil tasks untuk list tersebut
$tasks = [];
if ($active_list_id) {
    $stmt = $koneksi->prepare("SELECT * FROM tasks WHERE list_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $active_list_id);
    $stmt->execute();
    $tasks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>To-Do List</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="wrap">
    <div class="card lists">
      <h2>Daftar (Lists)</h2>
      <form action="tambah_list.php" method="post" style="margin-bottom:10px;">
        <input type="text" name="name" placeholder="Nama daftar baru" required>
        <button type="submit">Buat</button>
      </form>

      <ul>
        <?php if(count($lists) === 0): ?>
          <li><em>Belum ada daftar. Buat daftar pertama Anda.</em></li>
        <?php else: ?>
          <?php foreach($lists as $l): ?>
            <li>
              <div>
                <a href="index.php?list_id=<?php echo $l['id']; ?>" style="font-weight:bold;">
                  <?php echo htmlspecialchars($l['name']); ?>
                </a>
                <div class="small">dibuat: <?php echo $l['created_at']; ?></div>
              </div>
              <div class="actions">
                <a href="index.php?list_id=<?php echo $l['id']; ?>">Buka</a>
                <a href="hapus_list.php?id=<?php echo $l['id']; ?>" onclick="return confirm('Hapus daftar beserta tugasnya?')">Hapus</a>
              </div>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>
    </div>

    <div class="card tasks">
      <?php if(!$active_list_id): ?>
        <h2>Pilih daftar untuk melihat tugas</h2>
        <p class="small">Klik salah satu daftar di kiri untuk membuat/menampilkan tugas.</p>
      <?php else: 
        // Ambil nama list aktif untuk header
        $stmt = $koneksi->prepare("SELECT name FROM lists WHERE id = ?");
        $stmt->bind_param("i", $active_list_id);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $list_name = $r ? $r['name'] : 'Daftar';
      ?>
        <h2>Daftar: <?php echo htmlspecialchars($list_name); ?></h2>

        <!-- Form tambah task -->
        <form action="tambah_task.php" method="post" style="margin-bottom:12px;">
          <input type="hidden" name="list_id" value="<?php echo $active_list_id; ?>">
          <input type="text" name="title" placeholder="Nama tugas" required>
          <select name="priority">
            <option value="Rendah">Rendah</option>
            <option value="Sedang" selected>Sedang</option>
            <option value="Tinggi">Tinggi</option>
          </select>
          <input type="date" name="due_date">
          <button type="submit">Tambah Tugas</button>
        </form>

        <!-- Tabel tugas -->
        <?php if(count($tasks) === 0): ?>
          <p><em>Belum ada tugas pada daftar ini.</em></p>
        <?php else: ?>
          <table>
            <thead>
              <tr><th>No</th><th>Judul</th><th>Prioritas</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php $no=1; foreach($tasks as $t): ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td class="<?php echo ($t['status']=='Selesai') ? 'done' : ''; ?>">
                  <?php echo htmlspecialchars($t['title']); ?>
                </td>
                <td><?php echo $t['priority']; ?></td>
                <td><?php echo $t['due_date'] ?: '-'; ?></td>
                <td><?php echo $t['status']; ?></td>
                <td>
                  <?php if($t['status'] == 'Belum'): ?>
                    <a href="selesai_task.php?id=<?php echo $t['id']; ?>&list_id=<?php echo $active_list_id; ?>">Selesai</a>
                  <?php endif; ?>
                  <a href="edit_task.php?id=<?php echo $t['id']; ?>&list_id=<?php echo $active_list_id; ?>">Edit</a>
                  <a href="hapus_task.php?id=<?php echo $t['id']; ?>&list_id=<?php echo $active_list_id; ?>" onclick="return confirm('Hapus tugas?')">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

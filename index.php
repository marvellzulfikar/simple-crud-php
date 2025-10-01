<?php include 'koneksi.php'; ?>

<h2>Data Users</h2>
<a href="tambah.php">+ Tambah User</a>
<table border="1" cellpadding="5" cellspacing="0">
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Aksi</th>
  </tr>
  <?php
  $result = mysqli_query($conn, "SELECT * FROM users");
  while ($row = mysqli_fetch_assoc($result)) {
  ?>
    <tr>
      <td><?= $row['id']; ?></td>
      <td><?= $row['name']; ?></td>
      <td><?= $row['email']; ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> | 
        <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
      </td>
    </tr>
  <?php } ?>
</table>

<?php include 'koneksi.php'; ?>

<h2>Tambah User</h2>
<form method="POST">
  Nama: <input type="text" name="name"><br><br>
  Email: <input type="text" name="email"><br><br>
  <input type="submit" name="submit" value="Simpan">
</form>

<?php
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];

  mysqli_query($conn, "INSERT INTO users (name, email) VALUES ('$name', '$email')");
  header("Location: index.php");
}
?>

<?php include 'koneksi.php'; ?>

<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);
?>

<h2>Edit User</h2>
<form method="POST">
  Nama: <input type="text" name="name" value="<?= $user['name']; ?>"><br><br>
  Email: <input type="text" name="email" value="<?= $user['email']; ?>"><br><br>
  <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];

  mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
  header("Location: index.php");
}
?>


<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'"; // vulnerable to SQLi
  $res = $conn->query($sql);

  if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo "<p>Login berhasil! Selamat datang, " . htmlspecialchars($row['username']) . "</p>";
  } else {
    echo "<p style='color:red;'>Login gagal!</p>";
  }
}
?>
<h2>Login (vulnerable)</h2>
<form method="post">
  Username: <input type="text" name="username"><br>
  Password: <input type="password" name="password"><br>
  <button type="submit">Login</button>
</form>

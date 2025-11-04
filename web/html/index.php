
<?php
include('config.php');
echo "<h2>Daftar User (SQL Injection Test)</h2>";

if (isset($_GET['search'])) {
  $search = $_GET['search'];
  $sql = "SELECT id, username FROM users WHERE username LIKE '%$search%'"; // intentionally vulnerable
  $result = $conn->query($sql);

  if ($result) {
    while($row = $result->fetch_assoc()) {
      echo "User: " . htmlspecialchars($row['username']) . "<br>";
    }
  } else {
    echo "Query error: " . $conn->error;
  }
}
?>
<form method="get">
  <input type="text" name="search" placeholder="Cari user...">
  <input type="submit" value="Cari">
</form>
<p><a href='login.php'>Login form (vulnerable)</a> | <a href='upload.php'>Upload (no validation)</a> | <a href='headers.php'>Headers</a></p>

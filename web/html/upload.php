
<?php
if (isset($_FILES['file'])) {
  $target_dir = "uploads/";
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  $target = $target_dir . basename($_FILES['file']['name']);
  if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
    echo "File berhasil diupload ke $target<br>";
  } else {
    echo "Gagal upload file.";
  }
}
?>
<h3>Upload File (no validation)</h3>
<form method="POST" enctype="multipart/form-data">
  <input type="file" name="file"><br><br>
  <input type="submit" value="Upload">
</form>
<p>Untuk keamanan lab, uploaded files stored under /var/www/html/uploads</p>

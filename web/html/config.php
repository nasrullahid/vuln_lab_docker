
<?php
$servername = getenv('DB_HOST') ?: 'db';
$username = getenv('DB_USER') ?: 'vulnuser';
$password = getenv('DB_PASS') ?: 'vulnpass';
$dbname = getenv('DB_NAME') ?: 'vuln_lab';
$port = 3306;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>

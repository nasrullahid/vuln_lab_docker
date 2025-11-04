
<?php
// Show headers and server info (simulate disclosure)
echo '<h2>Headers & Server Info</h2>';
foreach (getallheaders() as $k=>$v) {
  echo htmlspecialchars($k) . ': ' . htmlspecialchars($v) . '<br>';
}
echo '<h3>PHP Info (truncated)</h3>';
if (isset($_GET['phpinfo'])) {
  phpinfo();
} else {
  echo 'Append ?phpinfo=1 to view phpinfo (for lab use)';
}

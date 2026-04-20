<?php
$mysqli = new mysqli('localhost', 'root', '', 'perpustakaan');
$hash = password_hash('admin123', PASSWORD_BCRYPT);
$mysqli->query("UPDATE users SET password='" . $mysqli->real_escape_string($hash) . "' WHERE role='admin'");
echo "Updated " . $mysqli->affected_rows . " admin rows. Hash: " . $hash;
$mysqli->close();

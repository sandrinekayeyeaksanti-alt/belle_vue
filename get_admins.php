<?php
require 'config.php';
$stmt = $pdo->query("SELECT * FROM admins");
while($row = $stmt->fetch()) {
    echo "Role: " . $row['role'] . " | Username: " . $row['username'] . "<br>";
}
?>

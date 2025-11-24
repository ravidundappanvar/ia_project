<?php
// create_admin.php - idempotent helper to create an admin user (remove file after use)
require_once __DIR__ . '/includes/db.php';

$username = 'Ravi';
$password = 'Ravi123';
$name = 'RAVI';
$username = 'vineet';
$password = 'vineet123';
$name = 'vineeth';

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admins (username,password_hash,name) VALUES (?,?,?) ON DUPLICATE KEY UPDATE id=id");
$stmt->bind_param('sss', $username, $hash, $name);
if($stmt->execute()){
  echo "Admin created (or already exists): $username / $password\n";
} else {
  echo "DB error: " . $stmt->error . "\n";
}

echo "Please delete this file after use for security.\n";

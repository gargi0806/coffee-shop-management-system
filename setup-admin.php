<?php
declare(strict_types=1);
/*
 * Run locally only: php setup-admin.php
 * Delete this file from any deployed environment after creating an admin.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line only.');
}
if (!file_exists(__DIR__ . '/config/config.php')) {
    fwrite(STDERR, "Copy config/config.example.php to config/config.php first.\n"); exit(1);
}
require __DIR__ . '/includes/db.php';
$name = readline('Admin name: ');
$email = readline('Admin email: ');
$password = readline('Admin password (min 12 chars): ');
if (strlen($password) < 12 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Use a valid email and password of at least 12 characters.\n"); exit(1);
}
$stmt = $pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
try {
    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    echo "Admin created. Remove setup-admin.php before deployment.\n";
} catch (PDOException $e) {
    fwrite(STDERR, "Could not create admin: " . $e->getMessage() . "\n"); exit(1);
}

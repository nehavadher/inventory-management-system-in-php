<?php
require_once __DIR__ . '/db.php';

$pdo = get_pdo_connection();

// Create admin user if not exists
$username = 'admin';
$passwordHash = password_hash('admin', PASSWORD_DEFAULT);

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$username]);
if (!$stmt->fetch()) {
    $ins = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
    $ins->execute([$username, $passwordHash]);
    echo "Seeded admin user (username: admin, password: admin)\n";
} else {
    echo "Admin user already exists.\n";
}

// Ensure base tables exist (run schema if needed)
$schemaPath = __DIR__ . '/schema.sql';
if (file_exists($schemaPath)) {
    // Simple import: split by semicolon; suitable for our simple schema
    $sql = file_get_contents($schemaPath);
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        if ($statement !== '') {
            $pdo->exec($statement);
        }
    }
}

?>



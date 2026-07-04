<?php
// DELETE THIS FILE AFTER DEBUGGING

echo "<pre>";

// 1. PHP version
echo "PHP: " . phpversion() . "\n\n";

// 2. .env readable?
$envPath = __DIR__ . '/.env';
echo ".env exists: " . (file_exists($envPath) ? 'YES' : 'NO') . "\n";
echo ".env readable: " . (is_readable($envPath) ? 'YES' : 'NO') . "\n\n";

// 3. Try DB connection
$host = 'sql202.infinityfree.com';
$name = 'if0_41917695_pearlx';
$user = 'if0_41917695';
$pass = 'LXaBUCe3VBQiUu';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass);
    echo "DB Connection: SUCCESS\n";
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(', ', $tables) . "\n";
} catch (Exception $e) {
    echo "DB Connection: FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
}

echo "</pre>";

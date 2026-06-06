<?php
$path = __DIR__ . '/database/database.sqlite';
if (!file_exists($path)) {
    echo "Missing database file: $path\n";
    exit(1);
}
$pdo = new PDO('sqlite:' . $path);
$stmt = $pdo->query('SELECT name FROM sqlite_master WHERE type="table" ORDER BY name');
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "Tables:\n";
foreach ($tables as $table) {
    echo $table . "\n";
}

$stmt = $pdo->query('SELECT migration FROM migrations ORDER BY id');
echo "\nMigrations:\n";
foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $migration) {
    echo $migration . "\n";
}

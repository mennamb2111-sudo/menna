<?php
$dir = __DIR__ . '/database/data/اماكن';
if (!is_dir($dir)) {
    echo "MISSING\n";
    exit(1);
}
foreach (scandir($dir) as $entry) {
    if ($entry === '.' || $entry === '..') {
        continue;
    }
    $path = $dir . '/' . $entry;
    echo $entry . ' | ' . (is_file($path) ? filesize($path) : 'dir') . PHP_EOL;
}

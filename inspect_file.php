<?php
$path = __DIR__ . '/database/data/courses/final_exams_2026_english (1).json';
if (! file_exists($path)) {
    echo "Missing file: $path\n";
    exit(1);
}
$json = json_decode(file_get_contents($path), true);
echo 'Type: ' . gettype($json) . "\n";
if (is_array($json)) {
    echo 'Top keys: ' . implode(', ', array_keys($json)) . "\n";
    $count = 0;
    foreach ($json as $key => $value) {
        echo "Key: $key -> type=" . gettype($value) . "\n";
        $count++;
        if ($count >= 10) break;
    }
}

<?php
function inspect($path)
{
    echo "== $path ==\n";
    if (!file_exists($path)) {
        echo "MISSING\n";
        return;
    }
    $data = json_decode(file_get_contents($path), true);
    if ($data === null) {
        echo "INVALID JSON\n";
        return;
    }
    echo 'Type: ' . gettype($data) . PHP_EOL;
    if (is_array($data)) {
        $count = count($data);
        echo 'Count: ' . $count . PHP_EOL;
        $sample = array_slice($data, 0, 5, true);
        foreach ($sample as $key => $value) {
            echo 'Key: ' . (string)$key . ' -> ' . (is_array($value) ? 'array' : gettype($value)) . PHP_EOL;
            if (is_array($value)) {
                echo '  Subkeys: ' . implode(', ', array_keys($value)) . PHP_EOL;
            }
        }
    }
}
$paths = [
    __DIR__ . '/database/data/اماكن/tanta_math_schedule_2025_2026 (1).json',
    __DIR__ . '/database/data/courses/final_exams_2026-05-13.json',
];
foreach ($paths as $path) {
    inspect($path);
}

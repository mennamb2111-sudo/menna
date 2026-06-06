<?php
function searchKeys($data, $prefix = '')
{
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $path = $prefix === '' ? $key : $prefix . '.' . $key;
            if (is_string($key) && preg_match('/room|name|department|course|code|title|عنوان|مكان|قسم|مدرج|قاعة|مقرر|كود/i', $key)) {
                echo 'KEY: ' . $path . ' (' . gettype($value) . ')' . PHP_EOL;
            }
            if (is_array($value)) {
                searchKeys($value, $path);
            }
        }
    }
}
$path = __DIR__ . '/database/data/اماكن/tanta_math_schedule_2025_2026 (1).json';
$data = json_decode(file_get_contents($path), true);
if ($data === null) {
    echo 'INVALID JSON' . PHP_EOL;
    exit(1);
}
searchKeys($data);

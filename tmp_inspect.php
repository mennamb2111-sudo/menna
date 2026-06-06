<?php
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/database/data/اماكن/Table (version 1) 2 term 2025-2026 (1).xlsx';
$spreadsheet = IOFactory::load($path);
foreach ($spreadsheet->getSheetNames() as $name) {
    echo "SHEET: $name\n";
    $sheet = $spreadsheet->getSheetByName($name);
    $rows = $sheet->rangeToArray('A1:Z20', null, true, true, true);
    foreach (array_slice($rows, 0, 10) as $r) {
        $line = [];
        foreach ($r as $v) {
            $line[] = is_null($v) ? '<null>' : str_replace("\n", ' ', (string)$v);
        }
        echo implode('|', $line) . "\n";
    }
}

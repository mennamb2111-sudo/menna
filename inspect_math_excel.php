<?php
require __DIR__ . '/vendor/autoload.php';
$files = glob(__DIR__ . '/database/data/*.xlsx');
$path = null;
foreach ($files as $file) {
    if (strpos($file, 'مقررات قسم الرياضيات ترم ثان 2025-2026.xlsx') !== false) {
        $path = $file;
        break;
    }
}
if (! $path) {
    echo "Math file not found\n";
    exit(1);
}

use PhpOffice\PhpSpreadsheet\IOFactory;

$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$reader->setReadEmptyCells(false);
$spreadsheet = $reader->load($path);
$sheet = $spreadsheet->getActiveSheet();
$rows = $sheet->rangeToArray('A1:Z20', null, true, true, true);
echo json_encode(['path' => $path, 'rows' => $rows], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

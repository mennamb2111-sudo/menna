<?php
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/database/data/مقررات قسم الرياضيات ترم ثان 2025-2026.xlsx';
if (! file_exists($path)) {
    echo "File missing: $path\n";
    exit(1);
}
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load($path);
foreach ($spreadsheet->getAllSheets() as $sheet) {
    echo "Sheet: " . $sheet->getTitle() . "\n";
    $rowCount = 0;
    foreach ($sheet->getRowIterator() as $row) {
        $cells = [];
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        foreach ($cellIterator as $cell) {
            $cells[] = trim((string) $cell->getValue());
        }
        echo json_encode($cells, JSON_UNESCAPED_UNICODE) . "\n";
        $rowCount++;
        if ($rowCount >= 20) break;
    }
    echo "---\n";
}

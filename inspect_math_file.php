<?php
require __DIR__ . '/vendor/autoload.php';
$path = __DIR__ . '/database/data/مقررات قسم الرياضيات ترم ثان 2025-2026.xlsx';
if (! file_exists($path)) {
    echo "File not found: $path\n";
    exit(1);
}
try {
    $reader = PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($path);
    $reader->setReadDataOnly(true);
    $reader->setReadEmptyCells(false);
    $spreadsheet = $reader->load($path);
} catch (Throwable $e) {
    echo 'Failed to load spreadsheet: ' . $e->getMessage() . "\n";
    exit(1);
}
$sheetNames = array_map(fn($sheet) => $sheet->getTitle(), $spreadsheet->getAllSheets());
echo 'Sheets: ' . implode(', ', $sheetNames) . "\n";
foreach ($spreadsheet->getAllSheets() as $sheet) {
    echo 'Sheet: ' . $sheet->getTitle() . "\n";
    $rows = 0;
    foreach ($sheet->getRowIterator() as $row) {
        $rows++;
        if ($rows > 20) break;
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        $cells = [];
        foreach ($cellIterator as $cell) {
            $cells[] = trim((string) $cell->getValue());
        }
        echo 'Row ' . $rows . ': ' . json_encode($cells, JSON_UNESCAPED_UNICODE) . "\n";
    }
}

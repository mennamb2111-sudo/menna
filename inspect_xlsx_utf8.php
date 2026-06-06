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
$output = [];
foreach ($spreadsheet->getAllSheets() as $sheet) {
    $sheetOutput = ['title' => $sheet->getTitle(), 'rows' => []];
    $rowCount = 0;
    foreach ($sheet->getRowIterator() as $row) {
        $cells = [];
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        foreach ($cellIterator as $cell) {
            $cells[] = trim((string) $cell->getValue());
        }
        $sheetOutput['rows'][] = $cells;
        $rowCount++;
        if ($rowCount >= 20) break;
    }
    $output[] = $sheetOutput;
}
file_put_contents(__DIR__ . '/math_xlsx_inspect_utf8.json', json_encode($output, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

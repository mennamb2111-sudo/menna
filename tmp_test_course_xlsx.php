<?php
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/database/data/مقررات قسم الرياضيات ترم ثان 2025-2026.xlsx';
if (!file_exists($path)) {
    echo "MISSING\n";
    exit(1);
}
try {
    $reader = IOFactory::createReaderForFile($path);
    $reader->setReadDataOnly(true);
    $reader->setReadEmptyCells(false);
    $spreadsheet = $reader->load($path);
    echo 'Sheets: ' . count($spreadsheet->getAllSheets()) . PHP_EOL;
    foreach ($spreadsheet->getAllSheets() as $sheet) {
        echo 'Sheet: ' . $sheet->getTitle() . PHP_EOL;
        $rows = [];
        foreach ($sheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $rowData = [];
            foreach ($cellIterator as $cell) {
                $rowData[$cell->getColumn()] = $cell->getValue();
            }
            $rows[] = $rowData;
            if (count($rows) >= 10) {
                break;
            }
        }
        foreach ($rows as $index => $row) {
            echo 'Row ' . ($index + 1) . ': ' . json_encode($row, JSON_UNESCAPED_UNICODE) . PHP_EOL;
        }
        echo '---' . PHP_EOL;
    }
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}

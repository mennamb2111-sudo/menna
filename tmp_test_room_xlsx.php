<?php
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/database/data/اماكن/Table (version 1) 2 term 2025-2026 (1).xlsx';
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
        $worksheet = $sheet;
        $highestRow = $worksheet->getHighestRow();
        $highestColumn = $worksheet->getHighestColumn();
        echo 'Highest: ' . $highestRow . ' x ' . $highestColumn . PHP_EOL;
        $rowCount = 0;
        foreach ($worksheet->getRowIterator() as $row) {
            $rowCount++;
            if ($rowCount > 50) {
                break;
            }
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $rowData = [];
            foreach ($cellIterator as $cell) {
                $rowData[$cell->getColumn()] = $cell->getValue();
            }
            echo 'Row ' . $row->getRowIndex() . ': ' . json_encode($rowData, JSON_UNESCAPED_UNICODE) . PHP_EOL;
        }
    }
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}

<?php
require __DIR__ . '/vendor/autoload.php';
$paths = [
    __DIR__ . '/database/data/مقررات قسم الرياضيات ترم ثان 2025-2026.xlsx',
    __DIR__ . '/database/data/اماكن/Table (version 1) 2 term 2025-2026 (1).xlsx',
];
foreach ($paths as $path) {
    echo "Inspecting: $path\n";
    if (! file_exists($path)) {
        echo "  Missing file\n";
        continue;
    }
    try {
        $reader = PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $reader->setReadEmptyCells(false);
        $spreadsheet = $reader->load($path);
    } catch (Throwable $e) {
        echo '  Load failed: ' . $e->getMessage() . "\n";
        continue;
    }
    foreach ($spreadsheet->getAllSheets() as $sheet) {
        echo '  Sheet: ' . $sheet->getTitle() . "\n";
        $r = 0;
        foreach ($sheet->getRowIterator() as $row) {
            $r++;
            if ($r > 15) break;
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $cells = [];
            foreach ($cellIterator as $cell) {
                $cells[] = trim((string) $cell->getValue());
            }
            echo '    Row ' . $r . ': ' . json_encode($cells, JSON_UNESCAPED_UNICODE) . "\n";
        }
    }
}

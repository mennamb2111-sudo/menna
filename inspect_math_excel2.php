<?php
require __DIR__ . '/vendor/autoload.php';

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

$files = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/database/data'));
foreach ($iterator as $file) {
    if ($file->isFile() && strtolower($file->getExtension()) === 'xlsx') {
        $files[] = $file->getRealPath();
    }
}
if (empty($files)) {
    echo "No XLSX files found under database/data\n";
    exit(1);
}
foreach ($files as $path) {
    echo "\nFILE: " . $path . "\n";
    $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
    foreach ($spreadsheet->getAllSheets() as $sheet) {
        echo "SHEET: " . $sheet->getTitle() . "\n";
        $highestRow = $sheet->getHighestRow();
        $endRow = min($highestRow, 200);
        for ($rowNum = 1; $rowNum <= $endRow; $rowNum++) {
            $row = $sheet->rangeToArray(sprintf('A%d:Z%d', $rowNum, $rowNum), null, true, true, true)[0];
            $cells = [];
            foreach ($row as $col => $val) {
                if ($val !== null && trim((string)$val) !== '') {
                    $cells[] = sprintf('[%s]%s', $col, trim((string)$val));
                }
            }
            if (! empty($cells)) {
                echo sprintf('%d: %s\n', $rowNum, implode(' | ', $cells));
            }
        }
        echo "---\n";
    }
}

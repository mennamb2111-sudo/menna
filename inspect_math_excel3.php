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
$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
$sheet = $spreadsheet->getActiveSheet();
$highestRow = $sheet->getHighestRow();
$highestColumn = $sheet->getHighestColumn();
echo "PATH=" . $path . "\n";
echo "MAXROW=" . $highestRow . "\n";
echo "MAXCOL=" . $highestColumn . "\n";
for ($row = 1; $row <= min($highestRow, 300); $row++) {
    $values = $sheet->rangeToArray("A{$row}:{$highestColumn}{$row}", null, true, true, true)[0];
    $nonEmpty = [];
    foreach ($values as $col => $val) {
        if ($val !== null && trim((string)$val) !== '') {
            $nonEmpty[] = sprintf('%s=%s', $col, trim((string)$val));
        }
    }
    if (!empty($nonEmpty)) {
        echo sprintf('%d: %s\n', $row, implode(' | ', $nonEmpty));
    }
}

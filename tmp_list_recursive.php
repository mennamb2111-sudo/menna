<?php
$dir = __DIR__ . '/database/data';
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS));
foreach ($it as $file) {
    echo $file->getPathname() . ' | ' . ($file->isDir() ? 'dir' : $file->getSize()) . PHP_EOL;
}

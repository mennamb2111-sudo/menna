<?php
$dir = __DIR__ . '/database/data';
foreach (scandir($dir) as $entry) {
    if ($entry === '.' || $entry === '..') {
        continue;
    }
    echo $entry . PHP_EOL;
}

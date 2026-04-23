<?php
$content = file_get_contents(__DIR__ . '/database/hippie_perfect_export.sql');
preg_match('/AK007.*?Xanh Ghi/s', $content, $m);
var_dump($m[0] ?? "Not found in perfect_export");

$content2 = file_get_contents(__DIR__ . '/database/yame_products_insert.sql');
preg_match('/AK007.*?Xanh Ghi/s', $content2, $m2);
var_dump($m2[0] ?? "Not found in yame_products_insert");

<?php
$c = file_get_contents('admin/warehouseAdmin.php');
$lines = explode("\n", $c);
for ($i=440; $i<475; $i++) {
    echo "Line " . ($i+1) . ": " . bin2hex(trim($lines[$i])) . " | " . trim(utf8_encode($lines[$i])) . "\n";
}

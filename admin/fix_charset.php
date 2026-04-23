<?php
$dir = __DIR__;
$files = glob($dir . "/*.php");

$fixed = 0;

foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Skip if already has http-equiv meta tag
    if (strpos($content, 'http-equiv="Content-Type"') !== false) {
        echo "[SKIP] " . basename($file) . " - Already has http-equiv\n";
        continue;
    }
    
    // Replace simple charset meta with http-equiv version
    $newContent = preg_replace(
        '/<meta\s+charset="utf-8"\s*>/',
        '<meta charset="utf-8" />' . "\n" . 
        '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />',
        $content,
        1
    );
    
    if ($newContent !== $content) {
        file_put_contents($file, $newContent);
        echo "[FIXED] " . basename($file) . "\n";
        $fixed++;
    } else {
        echo "[NO CHANGE] " . basename($file) . "\n";
    }
}

echo "\nFixed $fixed files.\n";
?>

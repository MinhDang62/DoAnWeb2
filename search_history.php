<?php
$historyDir = 'C:/Users/Minh Dang/AppData/Roaming/Code/User/History';
function searchFiles($dir) {
    if (!is_dir($dir)) return;
    $files = scandir($dir);
    foreach ($files as $f) {
        if ($f == '.' || $f == '..') continue;
        $path = $dir . '/' . $f;
        if (is_dir($path)) {
            searchFiles($path);
        } else {
            if (pathinfo($path, PATHINFO_EXTENSION) == 'php') {
                $size = filesize($path);
                if ($size > 40000 && $size < 60000) {
                    $content = file_get_contents($path);
                    // Match unique strings
                    if (strpos($content, '$thresholdWarning') !== false && strpos($content, 'lowStock') !== false) {
                        echo "Found target file: " . $path . " (Size: $size bytes)\n";
                        // Find the most recently modified one!
                    }
                }
            }
        }
    }
}
searchFiles($historyDir);

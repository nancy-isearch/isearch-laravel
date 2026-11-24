<?php
$source = dirname(__DIR__) . '/storage/app/public';
$dest = __DIR__ . '/storage';

function syncDirectory($src, $dst) {
    if (!is_dir($src)) return;
    if (!is_dir($dst)) @mkdir($dst, 0777, true);
    
    $dir = opendir($src);
    while (false !== ($file = readdir($dir))) {
        if ($file === '.' || $file === '..') continue;
        
        $srcPath = $src . '/' . $file;
        $dstPath = $dst . '/' . $file;
        
        if (is_dir($srcPath)) {
            syncDirectory($srcPath, $dstPath);
        } else {
            if (!file_exists($dstPath) || filesize($srcPath) !== filesize($dstPath)) {
                copy($srcPath, $dstPath);
                echo "Copied: " . $file . "\n";
            }
        }
    }
    closedir($dir);
}

syncDirectory($source, $dest);
echo "Sync completed successfully.\n";

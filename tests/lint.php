<?php
$dirs = [__DIR__ . '/../src', __DIR__ . '/../public'];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        continue; // Ignore le dossier s'il n'existe pas encore
    }
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $output = [];
            $returnVar = 0;
            exec('php -l ' . escapeshellarg($file->getPathname()), $output, $returnVar);
            if ($returnVar !== 0) {
                echo "[FAIL] " . $file->getPathname() . PHP_EOL;
                exit(1);
            }
            echo "[ OK ] " . $file->getPathname() . PHP_EOL;
        }
    }
}
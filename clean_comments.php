<?php

function stripCommentsFromFile($filePath) {
    $code = file_get_contents($filePath);
    $tokens = token_get_all($code);
    $output = '';

    foreach ($tokens as $token) {
        if (is_array($token)) {
            $id = $token[0];
            $text = $token[1];

            if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                $newlineCount = substr_count($text, "\n");
                if ($newlineCount > 0) {
                    $output .= str_repeat("\n", $newlineCount);
                }
            } else {
                $output .= $text;
            }
        } else {
            $output .= $token;
        }
    }

    $clean = preg_replace("/(\r?\n){3,}/", "\n\n", $output);
    if ($clean !== $code) {
        file_put_contents($filePath, $clean);
        echo "Cleaned comments in: " . $filePath . "\n";
    }
}

function scanDirRecursive($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $fullPath = $dir . DIRECTORY_SEPARATOR . $file;
        if (is_dir($fullPath)) {
            scanDirRecursive($fullPath);
        } elseif (pathinfo($fullPath, PATHINFO_EXTENSION) === 'php') {
            stripCommentsFromFile($fullPath);
        }
    }
}

$targetDirs = ['app', 'routes', 'database' . DIRECTORY_SEPARATOR . 'seeders'];

foreach ($targetDirs as $d) {
    if (is_dir($d)) {
        scanDirRecursive($d);
    }
}

echo "Done.\n";


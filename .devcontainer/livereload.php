<?php
header('Content-Type: text/plain');
header('Cache-Control: no-store');

$dir = new RecursiveDirectoryIterator('/workspaces/Egzaminy', FilesystemIterator::SKIP_DOTS);
$filter = new RecursiveCallbackFilterIterator($dir, function ($current) {
    return !in_array($current->getFilename(), ['.git', '.devcontainer', 'node_modules'], true);
});

$sig = '';
foreach (new RecursiveIteratorIterator($filter) as $file) {
    if ($file->isFile()) {
        $sig .= $file->getPathname() . ':' . $file->getMTime() . ':' . $file->getSize() . ';';
    }
}
echo md5($sig);

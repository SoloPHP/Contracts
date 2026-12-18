<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../src'));
$count = 0;

foreach ($files as $file) {
    if (!$file instanceof SplFileInfo || $file->getExtension() !== 'php') {
        continue;
    }

    $path = substr($files->getSubPathname(), 0, -4);
    $interface = 'Solo\\Contracts\\' . str_replace(DIRECTORY_SEPARATOR, '\\', $path);
    if (!interface_exists($interface)) {
        throw new RuntimeException("Cannot autoload interface $interface");
    }

    ++$count;
}

if ($count === 0) {
    throw new RuntimeException('No contracts found');
}

echo "Loaded $count interfaces.\n";

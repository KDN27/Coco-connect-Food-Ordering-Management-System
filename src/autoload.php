<?php

declare(strict_types=1);

/**
 * PSR-4 style autoloader for the CocoConnect namespace.
 *
 * Automatically resolves classes under CocoConnect\* to files inside src/.
 */
spl_autoload_register(static function (string $className): void {
    $prefix = 'CocoConnect\\';

    if (!str_starts_with($className, $prefix)) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

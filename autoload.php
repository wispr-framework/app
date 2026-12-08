<?php

declare(strict_types=1);

$prefixes = (require __DIR__ . '/boot.php')['autoload'];

spl_autoload_register(static function (string $class) use ($prefixes): void {
    foreach ($prefixes as $prefix => $dir) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

        if (is_file($file)) {
            require_once $file;

            return;
        }
    }
});

require dirname(__DIR__, 2) . '/src/helpers.php';

$vendor = dirname(__DIR__, 2) . '/vendor/autoload.php';

if (is_file($vendor)) {
    require_once $vendor;
}

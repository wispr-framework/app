<?php

declare(strict_types=1);

if (PHP_VERSION_ID < 80600) {
    fwrite(STDERR, "Wispr requires PHP 8.6 or newer, this is " . PHP_VERSION . ".\n");
    exit(1);
}

/**
 * The reference application: feature-first. Everything a feature needs lives in
 * its folder — controller, template, and later its migrations and tests.
 *
 * `autoload` is what the code may reference; `scan` is what the map reads.
 */
// Two homes for the kernel, and the app should not care which: beside this
// repository while it is the workshop, under vendor/ once Composer installed
// `wispr/core`. Copying this folder to start a project must not need an edit.
$kernel = dirname(__DIR__, 2) . '/src/';

if (!is_dir($kernel)) {
    $kernel = __DIR__ . '/vendor/wispr/core/src/';
}

return [
    'autoload' => [
        'App\\' => __DIR__ . '/app/',
        'Wispr\\' => $kernel,
    ],
    'scan' => [
        'App\\' => __DIR__ . '/app/',
    ],
];

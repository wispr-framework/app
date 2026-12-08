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
return [
    'autoload' => [
        'App\\' => __DIR__ . '/app/',
        'Wispr\\' => dirname(__DIR__, 2) . '/src/',
    ],
    'scan' => [
        'App\\' => __DIR__ . '/app/',
    ],
];

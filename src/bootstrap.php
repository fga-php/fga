<?php

declare(strict_types=1);

(static function (): void {
    $files = [
        __DIR__ . '/Internal/Type/functions.php',
        __DIR__ . '/ObjectRef/functions.php',
        __DIR__ . '/Page/functions.php',
        __DIR__ . '/ListResult/functions.php',
        __DIR__ . '/Check/functions.php',
        __DIR__ . '/Access/functions.php',
        __DIR__ . '/Trace/functions.php',
        __DIR__ . '/UsersetTree/functions.php',
        __DIR__ . '/Testing/functions.php',
    ];

    foreach ($files as $file) {
        require_once $file;
    }
})();

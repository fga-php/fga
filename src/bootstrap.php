<?php

declare(strict_types=1);

(static function (): void {
    $files = [
        __DIR__ . '/Internal/Validation/functions.php',
        __DIR__ . '/Internal/Type/functions.php',
        __DIR__ . '/Subject/functions.php',
        __DIR__ . '/Resource/functions.php',
        __DIR__ . '/Action/functions.php',
        __DIR__ . '/Page/functions.php',
        __DIR__ . '/Options/functions.php',
        __DIR__ . '/Evaluation/functions.php',
        __DIR__ . '/Evaluation/Batch/functions.php',
        __DIR__ . '/Search/functions.php',
        __DIR__ . '/Expand/functions.php',
        __DIR__ . '/Access/functions.php',
        __DIR__ . '/Trace/functions.php',
        __DIR__ . '/UsersetTree/functions.php',
        __DIR__ . '/Testing/functions.php',
    ];

    foreach ($files as $file) {
        require_once $file;
    }
})();

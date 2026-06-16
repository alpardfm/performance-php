<?php

declare(strict_types=1);

$benchmarks = [
    '01_allocation.php',
    '02_string_building.php',
    '03_array_operations.php',
    '04_loop_optimization.php',
    '05_json_processing.php',
    '06_algorithm.php',
];

foreach ($benchmarks as $file) {
    require __DIR__ . '/' . $file;
}

echo "\n✅ All benchmarks completed.\n\n";

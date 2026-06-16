<?php

declare(strict_types=1);

function bench(string $name, callable $fn, int $iterations = 100_000): void
{
    // Warmup
    for ($i = 0; $i < min(1000, $iterations / 10); $i++) {
        $fn();
    }

    $memBefore = memory_get_usage();
    $start = hrtime(true);

    for ($i = 0; $i < $iterations; $i++) {
        $fn();
    }

    $elapsed = (hrtime(true) - $start) / 1_000_000; // ms
    $memDelta = (memory_get_usage() - $memBefore) / 1024; // KB
    $opsPerSec = $elapsed > 0 ? (int)($iterations / ($elapsed / 1000)) : 0;
    $nsPerOp = (int)(($elapsed * 1_000_000) / $iterations);

    printf("  %-45s %10.2f ms | %12s ops/s | %6d ns/op\n",
        $name, $elapsed, number_format($opsPerSec), $nsPerOp);
}

function suite(string $title): void
{
    echo "\n" . str_repeat('=', 80) . "\n";
    echo "  $title\n";
    echo str_repeat('=', 80) . "\n";
}

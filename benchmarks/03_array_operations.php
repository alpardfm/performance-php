<?php

declare(strict_types=1);
require_once __DIR__ . '/utils.php';

suite('03. Array Operations: pre-size, isset vs array_key_exists');

$N = 10_000;

// --- Bad: append without pre-sizing ---
$collectAppend = function () use ($N) {
    $result = [];
    for ($i = 0; $i < $N; $i++) {
        $result[] = $i * 2;
    }
    return $result;
};

// --- Good: pre-fill with array_fill ---
$collectPrefill = function () use ($N) {
    $result = array_fill(0, $N, 0);
    for ($i = 0; $i < $N; $i++) {
        $result[$i] = $i * 2;
    }
    return $result;
};

// --- Good: range + array_map (C-level) ---
$collectMap = function () use ($N) {
    return array_map(fn($i) => $i * 2, range(0, $N - 1));
};

// --- Lookup: isset vs array_key_exists ---
$testArray = array_fill(0, $N, true);

$lookupIsset = function () use ($testArray, $N) {
    $count = 0;
    for ($i = 0; $i < $N; $i++) {
        if (isset($testArray[$i])) $count++;
    }
    return $count;
};

$lookupKeyExists = function () use ($testArray, $N) {
    $count = 0;
    for ($i = 0; $i < $N; $i++) {
        if (array_key_exists($i, $testArray)) $count++;
    }
    return $count;
};

bench('  array[] append (dynamic)', $collectAppend, 5_000);
bench('✅ array_fill + index assign', $collectPrefill, 5_000);
bench('✅ array_map (C-level)', $collectMap, 5_000);
bench('✅ isset() for key check', $lookupIsset, 2_000);
bench('❌ array_key_exists()', $lookupKeyExists, 2_000);

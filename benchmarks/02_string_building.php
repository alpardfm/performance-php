<?php

declare(strict_types=1);
require_once __DIR__ . '/utils.php';

suite('02. String Building: concat vs implode vs sprintf');

$items = array_map(fn($i) => "item-$i", range(0, 999));

// --- Bad: string concatenation in loop ---
$buildConcat = function () use ($items) {
    $result = '';
    foreach ($items as $item) {
        $result .= $item . ',';
    }
    return $result;
};

// --- Good: implode (C-level, single allocation) ---
$buildImplode = function () use ($items) {
    return implode(',', $items);
};

// --- Bad: sprintf in loop ---
$buildSprintf = function () use ($items) {
    $result = '';
    foreach ($items as $item) {
        $result = sprintf('%s%s,', $result, $item);
    }
    return $result;
};

// --- Good: array + implode ---
$buildArrayImplode = function () use ($items) {
    $parts = [];
    foreach ($items as $item) {
        $parts[] = $item;
    }
    return implode(',', $parts);
};

bench('❌ String concat in loop', $buildConcat, 5_000);
bench('✅ implode()', $buildImplode, 5_000);
bench('❌ sprintf in loop', $buildSprintf, 5_000);
bench('✅ array[] + implode', $buildArrayImplode, 5_000);

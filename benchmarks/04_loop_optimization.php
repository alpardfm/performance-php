<?php

declare(strict_types=1);
require_once __DIR__ . '/utils.php';

suite('04. Loop Optimization: for vs foreach, count in loop');

$data = range(0, 9999);

// --- Bad: count() in loop condition (recalculated each time) ---
$loopCountInCondition = function () use ($data) {
    $sum = 0;
    for ($i = 0; $i < count($data); $i++) {
        $sum += $data[$i];
    }
    return $sum;
};

// --- Good: cache count before loop ---
$loopCountCached = function () use ($data) {
    $sum = 0;
    $len = count($data);
    for ($i = 0; $i < $len; $i++) {
        $sum += $data[$i];
    }
    return $sum;
};

// --- Good: foreach (optimized internally for arrays) ---
$loopForeach = function () use ($data) {
    $sum = 0;
    foreach ($data as $val) {
        $sum += $val;
    }
    return $sum;
};

// --- Good: array_sum (C-level) ---
$arraySum = function () use ($data) {
    return array_sum($data);
};

// --- Bad: array_filter + array_map (2 passes) ---
$filterMapTwo = function () use ($data) {
    $even = array_filter($data, fn($x) => $x % 2 === 0);
    return array_map(fn($x) => $x * 2, $even);
};

// --- Good: single pass with foreach ---
$filterMapSingle = function () use ($data) {
    $result = [];
    foreach ($data as $x) {
        if ($x % 2 === 0) {
            $result[] = $x * 2;
        }
    }
    return $result;
};

bench('❌ for + count() in condition', $loopCountInCondition, 2_000);
bench('✅ for + cached count', $loopCountCached, 2_000);
bench('✅ foreach', $loopForeach, 2_000);
bench('✅ array_sum() (C-level)', $arraySum, 5_000);
bench('❌ array_filter + array_map (2x)', $filterMapTwo, 2_000);
bench('✅ single pass foreach', $filterMapSingle, 2_000);

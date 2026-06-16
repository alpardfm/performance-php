<?php

declare(strict_types=1);
require_once __DIR__ . '/utils.php';

suite('06. Algorithm: O(n²) vs O(n) with hash lookup');

$testData = range(0, 9999);
$testA = range(0, 4999);
$testB = range(2500, 7499);

// --- Bad: O(n²) — nested loop for duplicates ---
$duplicateNaive = function () use ($testData) {
    for ($i = 0; $i < count($testData); $i++) {
        for ($j = $i + 1; $j < count($testData); $j++) {
            if ($testData[$i] === $testData[$j]) return true;
        }
    }
    return false;
};

// --- Good: O(n) — array_flip + isset (hash lookup) ---
$duplicateFlip = function () use ($testData) {
    $seen = [];
    foreach ($testData as $item) {
        if (isset($seen[$item])) return true;
        $seen[$item] = true;
    }
    return false;
};

// --- Good: O(n) — count vs count(array_unique) ---
$duplicateUnique = function () use ($testData) {
    return count($testData) !== count(array_unique($testData));
};

// --- Bad: O(n*m) — in_array for intersection ---
$intersectionNaive = function () use ($testA, $testB) {
    $result = [];
    foreach ($testA as $x) {
        if (in_array($x, $testB, true)) {
            $result[] = $x;
        }
    }
    return $result;
};

// --- Good: O(n+m) — array_intersect (hash-based) ---
$intersectionBuiltin = function () use ($testA, $testB) {
    return array_intersect($testA, $testB);
};

// --- Good: O(n+m) — flip + isset ---
$intersectionFlip = function () use ($testA, $testB) {
    $setB = array_flip($testB);
    $result = [];
    foreach ($testA as $x) {
        if (isset($setB[$x])) $result[] = $x;
    }
    return $result;
};

bench('❌ Duplicate O(n²) [10k]', $duplicateNaive, 3);
bench('✅ Duplicate O(n) isset [10k]', $duplicateFlip, 2_000);
bench('✅ Duplicate array_unique [10k]', $duplicateUnique, 2_000);
bench('❌ Intersection in_array O(n*m)', $intersectionNaive, 5);
bench('✅ Intersection array_intersect', $intersectionBuiltin, 2_000);
bench('✅ Intersection flip+isset O(n+m)', $intersectionFlip, 2_000);

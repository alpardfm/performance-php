<?php

declare(strict_types=1);
require_once __DIR__ . '/utils.php';

suite('01. Object Allocation: stdClass vs array vs typed class');

// --- Bad: stdClass (dynamic properties, slow) ---
$createStdClass = function () {
    $obj = new stdClass();
    $obj->x = 1.0;
    $obj->y = 2.0;
    $obj->z = 3.0;
    return $obj;
};

// --- Good: associative array (optimized in PHP internals) ---
$createArray = function () {
    return ['x' => 1.0, 'y' => 2.0, 'z' => 3.0];
};

// --- Good: typed class (known shape, opcode optimized) ---
class Point {
    public function __construct(
        public readonly float $x,
        public readonly float $y,
        public readonly float $z,
    ) {}
}

$createTyped = function () {
    return new Point(1.0, 2.0, 3.0);
};

bench('❌ stdClass (dynamic)', $createStdClass, 500_000);
bench('✅ Associative array', $createArray, 500_000);
bench('✅ Typed class (readonly)', $createTyped, 500_000);

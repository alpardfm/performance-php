<?php

declare(strict_types=1);
require_once __DIR__ . '/utils.php';

suite('05. JSON Processing: encode/decode patterns');

$event = [
    'id' => 'evt-123',
    'type' => 'click',
    'timestamp' => 1700000000,
    'user_id' => 'usr-456',
    'payload' => 'button_checkout',
];
$jsonString = json_encode($event);

// --- Standard decode ---
$decodeStandard = function () use ($jsonString) {
    return json_decode($jsonString, true);
};

// --- Decode to object (slightly slower due to stdClass creation) ---
$decodeObject = function () use ($jsonString) {
    return json_decode($jsonString);
};

// --- Standard encode ---
$encodeStandard = function () use ($event) {
    return json_encode($event);
};

// --- Bad: encode with pretty print (more bytes, slower) ---
$encodePretty = function () use ($event) {
    return json_encode($event, JSON_PRETTY_PRINT);
};

// --- Good: encode with no escape (faster if no special chars) ---
$encodeUnescaped = function () use ($event) {
    return json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
};

// --- Bad: repeated encode/decode ---
$roundTrip = function () use ($jsonString) {
    $obj = json_decode($jsonString, true);
    return json_encode($obj);
};

bench('  json_decode (assoc array)', $decodeStandard, 200_000);
bench('  json_decode (stdClass)', $decodeObject, 200_000);
bench('  json_encode', $encodeStandard, 200_000);
bench('❌ json_encode (PRETTY_PRINT)', $encodePretty, 200_000);
bench('✅ json_encode (UNESCAPED)', $encodeUnescaped, 200_000);
bench('❌ decode + re-encode (round-trip)', $roundTrip, 200_000);

# ⚡ Performance PHP

Practical performance optimization patterns in PHP 8.1+ with benchmarks. Each pattern shows **Bad (naive)** vs **Good (optimized)** with measurable ns/op.

Zero dependencies. Pure PHP.

## Quick Start

```bash
# Run all benchmarks
make bench

# Run specific benchmark
make bench-02_string_building
make bench-06_algorithm
```

## Benchmarks

| # | Pattern | Principle | Speedup |
|---|---------|-----------|---------|
| 01 | stdClass vs typed class | Minimize Allocations | ~2x |
| 02 | String concat vs `implode()` | Implementation Opt | **6x** |
| 03 | Array ops, `isset` vs `array_key_exists` | Minimize Overheads | ~2x |
| 04 | Loop: `count()` in condition, foreach | Minimize Overheads | ~2-3x |
| 05 | JSON encode/decode patterns | Data Size Opt | ~10-20% |
| 06 | O(n²) vs O(n) with `isset` | Algorithmic Opt | **7500x** |

---

## Key Patterns

### 01. Object Allocation
```php
// ❌ stdClass: dynamic, slow property access
$obj = new stdClass(); $obj->x = 1;

// ✅ Typed class: known shape, OPcache optimized
class Point { public function __construct(public readonly float $x, ...) {} }

// ✅ Array: PHP's most optimized data structure
['x' => 1, 'y' => 2, 'z' => 3]
```

### 02. String Building
```php
// ❌ Concat in loop: O(n²), copies string each time
$result .= $item . ',';  // 196ms / 5k iter

// ✅ implode(): C-level, single allocation
implode(',', $items);  // 31ms / 5k iter — 6x faster

// ❌ sprintf in loop: extreme overhead
$result = sprintf('%s%s,', $result, $item);  // 509ms
```

### 03. Array Operations
```php
// ✅ isset() — language construct (no function call overhead)
if (isset($arr[$key])) ...

// ❌ array_key_exists() — function call each time
if (array_key_exists($key, $arr)) ...

// ✅ array_map with C callback
array_map(fn($i) => $i * 2, $data);
```

### 04. Loop Optimization
```php
// ❌ count() in condition: recalculated per iteration
for ($i = 0; $i < count($data); $i++)

// ✅ Cache length
$len = count($data);
for ($i = 0; $i < $len; $i++)

// ✅ foreach: optimized for PHP arrays
foreach ($data as $val)

// ✅ array_sum(): C-level implementation
array_sum($data);
```

### 05. JSON Processing
```php
// ✅ Compact flags (fewer bytes)
json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

// ❌ Pretty print (slower, more bytes)
json_encode($data, JSON_PRETTY_PRINT);
```

### 06. Algorithm Choice
```php
// ❌ O(n²): nested loop or in_array in loop
in_array($x, $bigArray);  // O(n) per call!

// ✅ O(n): array_flip + isset (hash-based O(1) lookup)
$set = array_flip($array);
isset($set[$x]);  // O(1)
```

---

## PHP-Specific Tips

| Tip | Why |
|-----|-----|
| `isset()` over `array_key_exists()` | Language construct vs function call |
| `implode()` over `.=` loop | C-level single allocation |
| `foreach` over `for` with `count()` | No repeated count, internal pointer |
| `array_flip()` + `isset()` | O(1) hash lookup vs O(n) `in_array()` |
| Typed properties / `readonly` | OPcache can optimize known shapes |
| `array_map/filter` | C-level iteration |
| Avoid `sprintf` in loops | Heavy format parsing overhead |
| `json_encode` flags | `UNESCAPED_*` avoids char-by-char escaping |
| OPcache enabled | Bytecode cached, no re-parse per request |
| Preloading (PHP 7.4+) | Classes loaded once, shared across requests |

---

## Performance Principles

| # | Principle | Benchmark |
|---|-----------|-----------|
| 1 | Algorithmic Optimization | `06_algorithm` |
| 2 | Implementation Optimization | `02_string`, `04_loop` |
| 3 | Data Size Optimization | `03_array`, `05_json` |
| 4 | Minimize Action Overheads | `01_allocation`, `03_array` (isset) |
| 5 | Measure, Don't Assume | All benchmarks with ns/op |

---

## Inspired By

- [Jenkov's Core Performance Optimization Principles](https://www.jenkov.com/tutorials/dev-essentials/software-performance-optimization-principles.html)
- [PHP Internals](https://www.phpinternalsbook.com/)
- [PHP The Right Way — Performance](https://phptherightway.com/#performance)

## License

MIT

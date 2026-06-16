.PHONY: bench

# Run all benchmarks
bench:
	php benchmarks/run_all.php

# Run specific benchmark
bench-%:
	php benchmarks/$*.php

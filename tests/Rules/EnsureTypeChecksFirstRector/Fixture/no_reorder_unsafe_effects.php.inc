<?php

expect($value)->toBe(sideEffect())->toBeInt();
expect($value)->toBeCustomExpectation()->toBeInt();
expect($value)->dd()->toBeInt();
expect($json)->json()->toHaveKey('id')->toBeArray();
expect(next($subjects))->toBe('first');
expect(next($subjects))->toBeInt();

-----

<?php

expect($value)->toBe(sideEffect())->toBeInt();
expect($value)->toBeCustomExpectation()->toBeInt();
expect($value)->dd()->toBeInt();
expect($json)->json()->toHaveKey('id')->toBeArray();
expect(next($subjects))->toBe('first');
expect(next($subjects))->toBeInt();

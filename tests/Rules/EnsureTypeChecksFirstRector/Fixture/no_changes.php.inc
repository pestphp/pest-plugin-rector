<?php

expect($a)->toBeInt()->toBe(10);
expect($b)->toBeString()->toContain('test');
expect($value)->toBe(sideEffect())->toBeInt();
expect($value)->toBeCustomExpectation()->toBeInt();
expect($value)->dd()->toBeInt();
expect($json)->json()->toHaveKey('id')->toBeArray();
expect($value)->toBe('first')->and($other)->toBeInt()->toBe('second');
expect(next($subjects))->toBe('first');
expect(next($subjects))->toBeInt();

?>
-----
<?php

expect($a)->toBeInt()->toBe(10);
expect($b)->toBeString()->toContain('test');
expect($value)->toBe(sideEffect())->toBeInt();
expect($value)->toBeCustomExpectation()->toBeInt();
expect($value)->dd()->toBeInt();
expect($json)->json()->toHaveKey('id')->toBeArray();
expect($value)->toBe('first')->and($other)->toBeInt()->toBe('second');
expect(next($subjects))->toBe('first');
expect(next($subjects))->toBeInt();

?>

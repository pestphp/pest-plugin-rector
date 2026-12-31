<?php

/** @var array<int, string> $values */
expect(in_array($value, $values, true))->toBeTrue('not found');
expect(in_array($value, $values, true))->toBeFalse(message: makeMessage());
expect(in_array($value, $values, true))->toBeTrue();
expect(in_array($value, $values, true))->toBeTrue(...$arguments);

-----
<?php

/** @var array<int, string> $values */
expect($value)->toBeIn($values, 'not found');
expect($value)->not->toBeIn($values, message: makeMessage());
expect($value)->toBeIn($values);
expect(in_array($value, $values, true))->toBeTrue(...$arguments);

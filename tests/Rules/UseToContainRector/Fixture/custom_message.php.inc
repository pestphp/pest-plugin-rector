<?php

/** @var array<int, string> $values */
expect(in_array($value, $values, true))->toBeTrue('not found');
expect(in_array($value, $values, true))->toBeFalse(message: makeMessage());
expect(in_array($value, $values, true))->not->toBeTrue('unexpected');
expect(in_array($value, $values, true))->toBeTrue(...$arguments);
expect(in_array($value, $values, true))->toBeTrue();

-----
<?php

/** @var array<int, string> $values */
expect(in_array($value, $values, true))->toBeTrue('not found');
expect(in_array($value, $values, true))->toBeFalse(message: makeMessage());
expect(in_array($value, $values, true))->not->toBeTrue('unexpected');
expect(in_array($value, $values, true))->toBeTrue(...$arguments);
expect($values)->toContain($value);

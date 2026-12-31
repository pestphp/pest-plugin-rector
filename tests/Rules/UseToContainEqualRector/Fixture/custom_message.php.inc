<?php

/** @var array<int, string> $values */
expect(in_array($value, $values, false))->toBeTrue('not found');
expect(in_array($value, $values, false))->toBeFalse(message: makeMessage());
expect(in_array($value, $values, false))->toBeTrue(...$arguments);
expect(in_array($value, $values, false))->toBeTrue();

-----
<?php

/** @var array<int, string> $values */
expect(in_array($value, $values, false))->toBeTrue('not found');
expect(in_array($value, $values, false))->toBeFalse(message: makeMessage());
expect(in_array($value, $values, false))->toBeTrue(...$arguments);
expect($values)->toContainEqual($value);

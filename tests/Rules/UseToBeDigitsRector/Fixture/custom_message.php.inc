<?php

/** @var string $value */
expect(ctype_digit($value))->toBeTrue('not digits');
expect(ctype_digit($value))->toBeFalse(message: makeMessage());
expect(ctype_digit($value))->toBeTrue();

-----
<?php

/** @var string $value */
expect($value)->toBeDigits('not digits');
expect($value)->not->toBeDigits(message: makeMessage());
expect($value)->toBeDigits();

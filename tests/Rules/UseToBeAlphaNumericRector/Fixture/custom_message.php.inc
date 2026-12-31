<?php

/** @var string $value */
expect(ctype_alnum($value))->toBeTrue('not alphanumeric');
expect(ctype_alnum($value))->toBeFalse(message: makeMessage());
expect(ctype_alnum($value))->toBeTrue();

-----
<?php

/** @var string $value */
expect($value)->toBeAlphaNumeric('not alphanumeric');
expect($value)->not->toBeAlphaNumeric(message: makeMessage());
expect($value)->toBeAlphaNumeric();

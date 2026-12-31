<?php

/** @var float $value */
expect(is_nan($value))->toBeTrue('not nan');
expect(is_nan($value))->toBeFalse(message: makeMessage());
expect(is_nan($value))->toBeTrue();

-----
<?php

/** @var float $value */
expect($value)->toBeNan('not nan');
expect($value)->not->toBeNan(message: makeMessage());
expect($value)->toBeNan();

<?php

/** @var float $value */
expect(is_infinite($value))->toBeTrue('not infinite');
expect(is_infinite($value))->toBeFalse(message: makeMessage());
expect(is_infinite($value))->toBeTrue();

-----
<?php

/** @var float $value */
expect($value)->toBeInfinite('not infinite');
expect($value)->not->toBeInfinite(message: makeMessage());
expect($value)->toBeInfinite();

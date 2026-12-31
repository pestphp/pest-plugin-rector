<?php

/** @var string $value */
expect(str_starts_with($value, 'pre'))->toBeTrue('missing prefix');
expect(str_starts_with($value, 'pre'))->toBeFalse(message: makeMessage());
expect(str_starts_with($value, 'pre'))->toBeTrue();

-----
<?php

/** @var string $value */
expect($value)->toStartWith('pre', 'missing prefix');
expect($value)->not->toStartWith('pre', message: makeMessage());
expect($value)->toStartWith('pre');

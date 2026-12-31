<?php

/** @var string $value */
expect(ctype_alpha($value))->toBeTrue('not alpha');
expect(ctype_alpha($value))->toBeFalse(message: makeMessage());
expect(ctype_alpha($value))->toBeTrue();

-----
<?php

/** @var string $value */
expect($value)->toBeAlpha('not alpha');
expect($value)->not->toBeAlpha(message: makeMessage());
expect($value)->toBeAlpha();

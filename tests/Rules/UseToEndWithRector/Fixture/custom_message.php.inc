<?php

/** @var string $value */
expect(str_ends_with($value, 'end'))->toBeTrue('missing suffix');
expect(str_ends_with($value, 'end'))->toBeFalse(message: makeMessage());
expect(str_ends_with($value, 'end'))->toBeTrue();

-----
<?php

/** @var string $value */
expect($value)->toEndWith('end', 'missing suffix');
expect($value)->not->toEndWith('end', message: makeMessage());
expect($value)->toEndWith('end');

<?php

/**
 * @var mixed $mixed
 * @var string $value
 * @var array<int, string> $arguments
 */
expect(ctype_xdigit($mixed))->toBeTrue();
expect(ctype_xdigit($value))->toBeTrue('custom message');
expect(ctype_xdigit(text: $value))->toBeTrue();
expect(ctype_xdigit(...$arguments))->toBeTrue();
expect(ctype_xdigit($value), 'description')->toBeTrue();
expect(ctype_xdigit($value))->toBeBool()->toBeTrue();
expect(ctype_xdigit($value))->toBeTrue(...$arguments);

?>
-----
<?php

/**
 * @var mixed $mixed
 * @var string $value
 * @var array<int, string> $arguments
 */
expect(ctype_xdigit($mixed))->toBeTrue();
expect(ctype_xdigit($value))->toBeTrue('custom message');
expect(ctype_xdigit(text: $value))->toBeTrue();
expect(ctype_xdigit(...$arguments))->toBeTrue();
expect(ctype_xdigit($value), 'description')->toBeTrue();
expect(ctype_xdigit($value))->toBeBool()->toBeTrue();
expect(ctype_xdigit($value))->toBeTrue(...$arguments);

?>

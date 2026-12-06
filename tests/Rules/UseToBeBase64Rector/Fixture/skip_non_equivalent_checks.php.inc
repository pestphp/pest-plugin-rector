<?php

/**
 * @var mixed $mixed
 * @var string $value
 * @var array<int, string> $arguments
 */
expect(base64_decode($mixed, true) !== false && base64_encode(base64_decode($mixed, true)) === $mixed)->toBeTrue();
expect(base64_decode($value) !== false && base64_encode(base64_decode($value)) === $value)->toBeTrue();
expect(base64_decode($value, false) !== false && base64_encode(base64_decode($value, false)) === $value)->toBeTrue();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue('custom message');
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value, 'description')->toBeTrue();
expect(base64_decode(text: $value, strict: true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();
expect(base64_decode(...$arguments) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();
expect(base64_decode(getValue(), true) !== false && base64_encode(base64_decode(getValue(), true)) === getValue())->toBeTrue();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $other)->toBeTrue();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeBool()->toBeTrue();

?>
-----
<?php

/**
 * @var mixed $mixed
 * @var string $value
 * @var array<int, string> $arguments
 */
expect(base64_decode($mixed, true) !== false && base64_encode(base64_decode($mixed, true)) === $mixed)->toBeTrue();
expect(base64_decode($value) !== false && base64_encode(base64_decode($value)) === $value)->toBeTrue();
expect(base64_decode($value, false) !== false && base64_encode(base64_decode($value, false)) === $value)->toBeTrue();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue('custom message');
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value, 'description')->toBeTrue();
expect(base64_decode(text: $value, strict: true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();
expect(base64_decode(...$arguments) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();
expect(base64_decode(getValue(), true) !== false && base64_encode(base64_decode(getValue(), true)) === getValue())->toBeTrue();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $other)->toBeTrue();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeBool()->toBeTrue();

?>

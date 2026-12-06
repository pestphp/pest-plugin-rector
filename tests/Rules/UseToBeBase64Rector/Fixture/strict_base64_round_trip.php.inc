<?php

/**
 * @var string $value
 */
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeFalse();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->not->toBeFalse();
expect(base64_decode('Zg==', true) !== false && base64_encode(base64_decode('Zg==', true)) === 'Zg==')->toBeTrue();

?>
-----
<?php

/**
 * @var string $value
 */
expect($value)->toBeBase64();
expect($value)->not->toBeBase64();
expect($value)->toBeBase64();
expect('Zg==')->toBeBase64();

?>

<?php

/**
 * @var string $value
 */
expect(ctype_xdigit($value))->toBeTrue();
expect(ctype_xdigit($value))->toBeFalse();
expect(ctype_xdigit($value))->not->toBeFalse();

?>
-----
<?php

/**
 * @var string $value
 */
expect($value)->toBeHexadecimal();
expect($value)->not->toBeHexadecimal();
expect($value)->toBeHexadecimal();

?>

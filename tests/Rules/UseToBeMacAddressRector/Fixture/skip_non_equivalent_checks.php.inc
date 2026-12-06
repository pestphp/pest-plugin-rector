<?php

/**
 * @var mixed $value
 * @var string $address
 */
expect(filter_var($value, FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_MAC, FILTER_FLAG_NO_PRIV_RANGE))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var(value: $address, filter: FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(value: filter_var($address, FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_MAC), 'description')->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_MAC))->not->toBeFalse('custom message');
expect(filter_var($address, FILTER_VALIDATE_MAC))->toBeTrue();
expect(filter_var($address))->not->toBeFalse();

?>
-----
<?php

/**
 * @var mixed $value
 * @var string $address
 */
expect(filter_var($value, FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_MAC, FILTER_FLAG_NO_PRIV_RANGE))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var(value: $address, filter: FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(value: filter_var($address, FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_MAC), 'description')->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_MAC))->not->toBeFalse('custom message');
expect(filter_var($address, FILTER_VALIDATE_MAC))->toBeTrue();
expect(filter_var($address))->not->toBeFalse();

?>

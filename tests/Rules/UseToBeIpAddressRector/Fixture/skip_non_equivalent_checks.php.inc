<?php

/**
 * @var mixed $value
 */
expect(filter_var($value, FILTER_VALIDATE_IP))->toBeTrue();
expect(filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4))->toBeTrue();
expect(filter_var($value, FILTER_VALIDATE_EMAIL))->toBeTrue();
expect(filter_var(value: $value, filter: FILTER_VALIDATE_IP))->toBeTrue();
expect(filter_var($value, FILTER_VALIDATE_IP))->toBeTrue('custom message');

?>
-----
<?php

/**
 * @var mixed $value
 */
expect(filter_var($value, FILTER_VALIDATE_IP))->toBeTrue();
expect(filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4))->toBeTrue();
expect(filter_var($value, FILTER_VALIDATE_EMAIL))->toBeTrue();
expect(filter_var(value: $value, filter: FILTER_VALIDATE_IP))->toBeTrue();
expect(filter_var($value, FILTER_VALIDATE_IP))->toBeTrue('custom message');

?>

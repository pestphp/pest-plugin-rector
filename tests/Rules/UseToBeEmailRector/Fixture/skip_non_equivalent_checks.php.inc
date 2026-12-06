<?php

/**
 * @var mixed $value
 * @var string $email
 */
expect(filter_var($value, FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var($email, FILTER_VALIDATE_EMAIL, FILTER_FLAG_EMAIL_UNICODE))->not->toBeFalse();
expect(filter_var($email, FILTER_VALIDATE_IP))->not->toBeFalse();
expect(filter_var(value: $email, filter: FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(value: filter_var($email, FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var($email, FILTER_VALIDATE_EMAIL))->not->toBeFalse('custom message');
expect(filter_var($email, FILTER_VALIDATE_EMAIL))->toBeTrue();
expect(filter_var($email))->not->toBeFalse();

?>
-----
<?php

/**
 * @var mixed $value
 * @var string $email
 */
expect(filter_var($value, FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var($email, FILTER_VALIDATE_EMAIL, FILTER_FLAG_EMAIL_UNICODE))->not->toBeFalse();
expect(filter_var($email, FILTER_VALIDATE_IP))->not->toBeFalse();
expect(filter_var(value: $email, filter: FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(value: filter_var($email, FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var($email, FILTER_VALIDATE_EMAIL))->not->toBeFalse('custom message');
expect(filter_var($email, FILTER_VALIDATE_EMAIL))->toBeTrue();
expect(filter_var($email))->not->toBeFalse();

?>

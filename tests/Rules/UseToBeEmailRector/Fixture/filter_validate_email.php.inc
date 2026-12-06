<?php

/**
 * @var string $email
 */
expect(filter_var($email, FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var('alice@example.com', FILTER_VALIDATE_EMAIL))->not->toBeFalse();
expect(filter_var($email, FILTER_VALIDATE_EMAIL))->toBeFalse();

?>
-----
<?php

/**
 * @var string $email
 */
expect($email)->toBeEmail();
expect('alice@example.com')->toBeEmail();
expect($email)->not->toBeEmail();

?>

<?php

/**
 * @var string $address
 */
expect(filter_var($address, FILTER_VALIDATE_IP))->not->toBeFalse();
expect(filter_var('127.0.0.1', FILTER_VALIDATE_IP))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_IP))->toBeFalse();

?>
-----
<?php

/**
 * @var string $address
 */
expect($address)->toBeIpAddress();
expect('127.0.0.1')->toBeIpAddress();
expect($address)->not->toBeIpAddress();

?>

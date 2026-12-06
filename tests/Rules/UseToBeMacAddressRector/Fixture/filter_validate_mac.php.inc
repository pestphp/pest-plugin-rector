<?php

/**
 * @var string $address
 */
expect(filter_var($address, FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(filter_var('00:11:22:33:44:55', FILTER_VALIDATE_MAC))->not->toBeFalse();
expect(filter_var($address, FILTER_VALIDATE_MAC))->toBeFalse();

?>
-----
<?php

/**
 * @var string $address
 */
expect($address)->toBeMacAddress();
expect('00:11:22:33:44:55')->toBeMacAddress();
expect($address)->not->toBeMacAddress();

?>

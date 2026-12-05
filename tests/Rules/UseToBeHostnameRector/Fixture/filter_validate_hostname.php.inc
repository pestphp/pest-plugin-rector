<?php

/**
 * @var string $hostname
 */
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var('example.com', FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->toBeFalse();

?>
-----
<?php

/**
 * @var string $hostname
 */
expect($hostname)->toBeHostname();
expect('example.com')->toBeHostname();
expect($hostname)->not->toBeHostname();

?>

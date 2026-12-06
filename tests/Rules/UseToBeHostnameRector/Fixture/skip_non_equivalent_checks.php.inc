<?php

/**
 * @var mixed $value
 * @var string $hostname
 */
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME | FILTER_FLAG_IPV4))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_URL, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var(value: $hostname, filter: FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(value: filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var(...$arguments))->not->toBeFalse();
expect(...$expectArguments)->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME), 'description')->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse('custom message');
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->toBeTrue();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME | FILTER_FLAG_HOSTNAME))->not->toBeFalse();

?>
-----
<?php

/**
 * @var mixed $value
 * @var string $hostname
 */
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME | FILTER_FLAG_IPV4))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_URL, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var(value: $hostname, filter: FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(value: filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var(...$arguments))->not->toBeFalse();
expect(...$expectArguments)->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME), 'description')->not->toBeFalse();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse('custom message');
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->toBeTrue();
expect(filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME | FILTER_FLAG_HOSTNAME))->not->toBeFalse();

?>

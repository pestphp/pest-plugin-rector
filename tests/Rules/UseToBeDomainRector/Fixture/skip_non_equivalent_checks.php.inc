<?php

/**
 * @var mixed $value
 * @var string $domain
 * @var string $other
 * @var array<int, mixed> $arguments
 */
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($value, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME | FILTER_FLAG_IPV4) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_URL, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var(value: $domain, filter: FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(str_contains($domain, '.') && filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false)->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false || str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false && str_contains($domain, '.'))->toBeFalse();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, $other))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($other, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue('custom message');
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeFalse('custom message');
expect(filter_var(...$arguments))->toBeTrue();

?>
-----
<?php

/**
 * @var mixed $value
 * @var string $domain
 * @var string $other
 * @var array<int, mixed> $arguments
 */
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($value, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME | FILTER_FLAG_IPV4) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_URL, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var(value: $domain, filter: FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, options: FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(str_contains($domain, '.') && filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false)->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false || str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false && str_contains($domain, '.'))->toBeFalse();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, $other))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($other, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue('custom message');
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeFalse('custom message');
expect(filter_var(...$arguments))->toBeTrue();

?>

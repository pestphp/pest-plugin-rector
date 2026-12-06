<?php

/**
 * @var string $domain
 */
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeFalse();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->not->toBeFalse();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->not->toBeTrue();

?>
-----
<?php

/**
 * @var string $domain
 */
expect($domain)->toBeDomain();
expect($domain)->not->toBeDomain();
expect($domain)->toBeDomain();
expect($domain)->not->toBeDomain();

?>

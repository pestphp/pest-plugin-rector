<?php

/** @var string $value */
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->toBeFalse()->toBeString();
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->toBeFalse()->toBeBool();
$assertion = expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->toBeFalse();

<?php

/** @var string $value */
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($value, '.'))->toBeTrue()->toBeString();
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($value, '.'))->toBeTrue()->toBeBool();
$assertion = expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($value, '.'))->toBeTrue();

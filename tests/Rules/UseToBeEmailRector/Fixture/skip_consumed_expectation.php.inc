<?php

/** @var string $value */
expect(filter_var($value, FILTER_VALIDATE_EMAIL))->toBeFalse()->toBeString();
expect(filter_var($value, FILTER_VALIDATE_EMAIL))->toBeFalse()->toBeBool();
$assertion = expect(filter_var($value, FILTER_VALIDATE_EMAIL))->toBeFalse();

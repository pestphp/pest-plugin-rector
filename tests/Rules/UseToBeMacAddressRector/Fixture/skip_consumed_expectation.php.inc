<?php

/** @var string $value */
expect(filter_var($value, FILTER_VALIDATE_MAC))->toBeFalse()->toBeString();
expect(filter_var($value, FILTER_VALIDATE_MAC))->toBeFalse()->toBeBool();
$assertion = expect(filter_var($value, FILTER_VALIDATE_MAC))->toBeFalse();

<?php

/** @var string $value */
expect(filter_var($value, FILTER_VALIDATE_IP))->toBeFalse()->toBeString();
expect(filter_var($value, FILTER_VALIDATE_IP))->toBeFalse()->toBeBool();
$assertion = expect(filter_var($value, FILTER_VALIDATE_IP))->toBeFalse();

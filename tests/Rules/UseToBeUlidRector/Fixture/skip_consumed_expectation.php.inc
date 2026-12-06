<?php

/** @var string $value */
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(1)->toBeString();
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(1)->toBeInt();
$assertion = expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(1);

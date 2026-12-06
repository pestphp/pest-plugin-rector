<?php

/** @var string $value */
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue()->toBeString();
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue()->toBeBool();
$assertion = expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();

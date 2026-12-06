<?php

/** @var string $value */
expect(ctype_xdigit($value))->toBeTrue()->toBeString();
expect(ctype_xdigit($value))->toBeTrue()->toBeBool();
$assertion = expect(ctype_xdigit($value))->toBeTrue();
expect(value: ctype_xdigit($value))->toBeTrue();

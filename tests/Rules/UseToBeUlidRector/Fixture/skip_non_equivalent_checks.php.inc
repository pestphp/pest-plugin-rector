<?php

/**
 * @var mixed $value
 * @var string $subject
 * @var array<int, mixed> $arguments
 * @var array<int, string> $matches
 */
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/i', $subject))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject, $matches))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject, $matches, PREG_OFFSET_CAPTURE))->toBe(1);
expect(preg_match(pattern: '/^[0-9A-HJKMNP-TV-Z]{26}$/', subject: $subject))->toBe(1);
expect(preg_match(...$arguments))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBeTrue();
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(1, 'custom message');
expect(preg_match('/[/', $subject))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(2);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject), 'description')->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(expected: 1);
expect(preg_match(ulidPatternWithSideEffect(), $subject))->toBe(1);

?>
-----
<?php

/**
 * @var mixed $value
 * @var string $subject
 * @var array<int, mixed> $arguments
 * @var array<int, string> $matches
 */
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/i', $subject))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject, $matches))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject, $matches, PREG_OFFSET_CAPTURE))->toBe(1);
expect(preg_match(pattern: '/^[0-9A-HJKMNP-TV-Z]{26}$/', subject: $subject))->toBe(1);
expect(preg_match(...$arguments))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBeTrue();
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(1, 'custom message');
expect(preg_match('/[/', $subject))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(2);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject), 'description')->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(expected: 1);
expect(preg_match(ulidPatternWithSideEffect(), $subject))->toBe(1);

?>

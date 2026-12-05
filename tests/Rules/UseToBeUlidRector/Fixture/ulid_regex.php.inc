<?php

/**
 * @var string $value
 */
function subjectWithSideEffect(): string
{
    static $calls = 0;
    $calls++;

    return '01ARZ3NDEKTSV4RRFFQ69G5FAV';
}

expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(0);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->not->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->not->toBe(0);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', subjectWithSideEffect()))->toBe(1);

?>
-----
<?php

/**
 * @var string $value
 */
function subjectWithSideEffect(): string
{
    static $calls = 0;
    $calls++;

    return '01ARZ3NDEKTSV4RRFFQ69G5FAV';
}

expect($value)->toBeUlid();
expect($value)->not->toBeUlid();
expect($value)->not->toBeUlid();
expect($value)->toBeUlid();
expect(subjectWithSideEffect())->toBeUlid();

?>

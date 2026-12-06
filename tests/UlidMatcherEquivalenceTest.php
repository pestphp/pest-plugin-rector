<?php

declare(strict_types=1);

function ulidSubjectWithSideEffect(array &$events, string $value): string
{
    $events[] = 'subject';

    return $value;
}

test('toBeUlid agrees with Pest ULID validation and preserves one subject evaluation', function (string $value): void {
    $regexEvents = [];
    $matches = preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', ulidSubjectWithSideEffect($regexEvents, $value)) === 1;
    $regexEvents[] = 'assertion';

    expect($regexEvents)->toBe(['subject', 'assertion']);

    $matcherEvents = [];
    if ($matches) {
        expect(ulidSubjectWithSideEffect($matcherEvents, $value))->toBeUlid();
    } else {
        expect(ulidSubjectWithSideEffect($matcherEvents, $value))->not->toBeUlid();
    }

    $matcherEvents[] = 'assertion';

    expect($matcherEvents)->toBe(['subject', 'assertion']);
})->with([
    'canonical ULID' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
    'ULID with lowercase letters' => '01arz3ndektsv4rrffq69g5fav',
    'excluded character' => '01ARZ3NDEKTSV4RRFFQ69G5FAI',
    'wrong length' => '01ARZ3NDEKTSV4RRFFQ69G5FA',
    'newline accepted by exact pattern' => "01ARZ3NDEKTSV4RRFFQ69G5FAV\n",
    'empty value' => '',
]);

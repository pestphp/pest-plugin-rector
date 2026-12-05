<?php

declare(strict_types=1);

test('toBeHexadecimal agrees with ctype_xdigit for string values', function (): void {
    foreach ([
        '0',
        'deadbeef',
        'ABCDEF',
        '0123456789abcdef',
        '',
        '0x12',
        'dead-beef',
        'xyz',
        "1\n",
        "\0",
    ] as $value) {
        if (ctype_xdigit($value)) {
            expect($value)->toBeHexadecimal();

            continue;
        }

        expect($value)->not->toBeHexadecimal();
    }
});

test('both forms evaluate the subject once', function (): void {
    $evaluations = 0;
    $read = static function () use (&$evaluations): string {
        $evaluations++;

        return 'deadbeef';
    };

    expect(ctype_xdigit($read()))->toBeTrue();
    expect($evaluations)->toBe(1);

    $evaluations = 0;

    expect($read())->toBeHexadecimal();
    expect($evaluations)->toBe(1);
});

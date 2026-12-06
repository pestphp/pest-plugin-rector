<?php

declare(strict_types=1);

test('toBeBase64 agrees with strict Base64 round-trip validation', function (): void {
    foreach ([
        '',
        'Zg==',
        'YQ==',
        'AA==',
        '////',
        'YWJj',
        'Zg',
        'Zh==',
        "Zg==\n",
        'A===',
        '!!!!',
    ] as $value) {
        $decoded = base64_decode($value, true);
        $isBase64 = $decoded !== false && base64_encode($decoded) === $value;

        if ($isBase64) {
            expect($value)->toBeBase64();

            continue;
        }

        expect($value)->not->toBeBase64();
    }
});

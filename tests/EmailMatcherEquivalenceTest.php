<?php

declare(strict_types=1);

test('toBeEmail agrees with unflagged FILTER_VALIDATE_EMAIL', function (string $email): void {
    if (filter_var($email, FILTER_VALIDATE_EMAIL) !== false) {
        expect($email)->toBeEmail();

        return;
    }

    expect($email)->not->toBeEmail();
})->with([
    'valid address' => 'alice@example.com',
    'valid subdomain address' => 'alice@mail.example.com',
    'missing at sign' => 'alice.example.com',
    'missing domain' => 'alice@',
    'empty value' => '',
]);

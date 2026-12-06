<?php

declare(strict_types=1);

test('toBeMacAddress agrees with unflagged FILTER_VALIDATE_MAC', function (string $address): void {
    if (filter_var($address, FILTER_VALIDATE_MAC) !== false) {
        expect($address)->toBeMacAddress();

        return;
    }

    expect($address)->not->toBeMacAddress();
})->with([
    'colon separated address' => '00:11:22:33:44:55',
    'hyphen separated address' => '00-11-22-33-44-55',
    'invalid address' => 'not-a-mac',
    'empty value' => '',
]);

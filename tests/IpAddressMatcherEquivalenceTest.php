<?php

declare(strict_types=1);

test('toBeIpAddress agrees with unflagged FILTER_VALIDATE_IP', function (string $address): void {
    if (filter_var($address, FILTER_VALIDATE_IP) !== false) {
        expect($address)->toBeIpAddress();

        return;
    }

    expect($address)->not->toBeIpAddress();
})->with([
    'ipv4' => '192.0.2.1',
    'ipv6' => '2001:db8::1',
    'hostname' => 'example.com',
    'empty' => '',
    'malformed' => '999.0.0.1',
]);

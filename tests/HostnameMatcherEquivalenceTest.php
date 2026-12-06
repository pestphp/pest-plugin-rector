<?php

declare(strict_types=1);

test('toBeHostname agrees with FILTER_VALIDATE_DOMAIN using FILTER_FLAG_HOSTNAME', function (string $hostname): void {
    if (filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false) {
        expect($hostname)->toBeHostname();

        return;
    }

    expect($hostname)->not->toBeHostname();
})->with([
    'fully qualified hostname' => 'example.com',
    'local hostname' => 'localhost',
    'subdomain' => 'mail.example.com',
    'leading hyphen' => '-invalid.example',
    'trailing hyphen' => 'invalid-.example',
    'underscore' => 'invalid_name.example',
    'empty value' => '',
    'spaces' => 'invalid hostname',
]);

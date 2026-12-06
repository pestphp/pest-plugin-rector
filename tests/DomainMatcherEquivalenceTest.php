<?php

declare(strict_types=1);

function domainWithSideEffect(array &$calls): string
{
    $calls[] = 'read';

    return count($calls) === 1 ? 'example.com' : 'localhost';
}

test('toBeDomain agrees with the hostname filter and dot check', function (string $domain): void {
    $isDomain = filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false
        && str_contains($domain, '.');

    if ($isDomain) {
        expect($domain)->toBeDomain();

        return;
    }

    expect($domain)->not->toBeDomain();
})->with([
    'domain' => 'example.com',
    'subdomain' => 'mail.example.com',
    'local hostname' => 'localhost',
    'hostname without dot' => 'example',
    'trailing dot' => 'example.',
    'leading dot' => '.example',
    'adjacent dots' => 'example..com',
    'underscore' => 'example_name.com',
    'empty value' => '',
    'trailing newline' => "example.com\n",
]);

test('domain matching reads side-effecting expressions twice in the original predicate', function (): void {
    $calls = [];

    $original = filter_var(domainWithSideEffect($calls), FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false
        && str_contains(domainWithSideEffect($calls), '.');

    expect($original)->toBeFalse();
    expect($calls)->toBe(['read', 'read']);

    $calls = [];
    expect(domainWithSideEffect($calls))->toBeDomain();
    expect($calls)->toBe(['read']);
});

<?php

namespace CustomDomain;

function filter_var(string $value, int $filter, int $flags): string|false
{
    return false;
}

function str_contains(string $haystack, string $needle): bool
{
    return true;
}

function check(string $domain): void
{
    expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
}

?>
-----
<?php

namespace CustomDomain;

function filter_var(string $value, int $filter, int $flags): string|false
{
    return false;
}

function str_contains(string $haystack, string $needle): bool
{
    return true;
}

function check(string $domain): void
{
    expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
}

?>

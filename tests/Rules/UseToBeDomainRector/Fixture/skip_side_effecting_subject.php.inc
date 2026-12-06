<?php

function changingDomain(array &$calls): string
{
    $calls[] = 'read';

    return count($calls) === 1 ? 'example.com' : 'localhost';
}

function checkDomain(array &$calls): void
{
    expect(filter_var(changingDomain($calls), FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains(changingDomain($calls), '.'))->toBeTrue();
}

?>
-----
<?php

function changingDomain(array &$calls): string
{
    $calls[] = 'read';

    return count($calls) === 1 ? 'example.com' : 'localhost';
}

function checkDomain(array &$calls): void
{
    expect(filter_var(changingDomain($calls), FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains(changingDomain($calls), '.'))->toBeTrue();
}

?>

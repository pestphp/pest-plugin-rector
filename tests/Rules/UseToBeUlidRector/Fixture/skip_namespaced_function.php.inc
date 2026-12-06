<?php

namespace CustomRegex;

function preg_match(string $pattern, string $subject): int
{
    return 0;
}

function check(string $subject): void
{
    expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(1);
}

?>
-----
<?php

namespace CustomRegex;

function preg_match(string $pattern, string $subject): int
{
    return 0;
}

function check(string $subject): void
{
    expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $subject))->toBe(1);
}

?>

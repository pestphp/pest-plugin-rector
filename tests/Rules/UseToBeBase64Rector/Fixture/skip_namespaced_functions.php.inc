<?php

namespace Fixture;

/**
 * @var string $value
 */
function base64_decode(mixed $value, bool $strict = false): string|false
{
    return false;
}

function base64_encode(string $value): string
{
    return $value;
}

expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();

?>
-----
<?php

namespace Fixture;

/**
 * @var string $value
 */
function base64_decode(mixed $value, bool $strict = false): string|false
{
    return false;
}

function base64_encode(string $value): string
{
    return $value;
}

expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();

?>

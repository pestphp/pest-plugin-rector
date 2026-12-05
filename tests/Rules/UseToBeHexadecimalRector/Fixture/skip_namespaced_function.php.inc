<?php

namespace Fixture;

/**
 * @var string $value
 */
function ctype_xdigit(string $value): bool
{
    return true;
}

expect(ctype_xdigit($value))->toBeTrue();

?>
-----
<?php

namespace Fixture;

/**
 * @var string $value
 */
function ctype_xdigit(string $value): bool
{
    return true;
}

expect(ctype_xdigit($value))->toBeTrue();

?>

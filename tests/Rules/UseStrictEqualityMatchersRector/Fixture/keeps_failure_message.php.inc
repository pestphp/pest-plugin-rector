<?php

test('keeps the failure message', function () {
    $value = '';
    $other = 'x';

    expect($value === '')->toBeTrue('value is not blank');
    expect($value !== $other)->toBeTrue('value equals other');
});

?>
-----
<?php

test('keeps the failure message', function () {
    $value = '';
    $other = 'x';

    expect($value)->toBe('', 'value is not blank');
    expect($value)->not->toBe($other, 'value equals other');
});

?>

<?php

test('both values are blank', function () {
    $first = '';
    $second = 'not blank';

    expect($first === '')->toBeTrue()
        ->and($second === '')->toBeTrue();
});

?>
-----
<?php

test('both values are blank', function () {
    $first = '';
    $second = 'not blank';

    expect($first)->toBe('')
        ->and($second === '')->toBeTrue();
});

?>

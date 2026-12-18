<?php

test('converts negated matchers on the item', function () {
    foreach ($outputs as $output) {
        expect($output)->not->toContain('<script')->not->toBeEmpty();
    }
});

?>
-----
<?php

test('converts negated matchers on the item', function () {
    expect($outputs)->each->not->toContain('<script')->not->toBeEmpty();
});

?>

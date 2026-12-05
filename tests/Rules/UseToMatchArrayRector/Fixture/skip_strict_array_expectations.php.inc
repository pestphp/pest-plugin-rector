<?php

test('checks strict identity at both keys', function (): void {
    $values = ['first' => '1', 'second' => 2];

    expect($values['first'])->toBe(1);
    expect($values['second'])->toEqual(2);
});

test('checks strict identity at the final key', function (): void {
    $values = ['first' => 1, 'second' => '2'];

    expect($values['first'])->toEqual(1);
    expect($values['second'])->toBe(2);
});

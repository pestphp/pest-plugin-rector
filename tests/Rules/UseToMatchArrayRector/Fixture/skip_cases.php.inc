<?php

namespace Tests\Rules\UseToMatchArrayRector\Fixture;

test('skips single expectations', function () {
    $array = ['name' => 'Nuno'];

    expect($array['name'])->toEqual('Nuno');
});

test('skips expectations on different arrays', function () {
    $user = ['name' => 'Nuno'];
    $team = ['name' => 'Pest'];

    expect($user['name'])->toEqual('Nuno');
    expect($team['name'])->toEqual('Pest');
});

test('skips non consecutive expectations', function () {
    $array = ['name' => 'Nuno', 'email' => 'nuno@example.com'];

    expect($array['name'])->toEqual('Nuno');
    $other = 1;
    expect($array['email'])->toEqual('nuno@example.com');
});

test('skips when a following assertion is not toEqual', function () {
    $array = ['tags' => ['php'], 'name' => 'Nuno'];

    expect($array['name'])->toEqual('Nuno');
    expect($array['tags'])->toContain('php');
});

test('skips when the first assertion is not toEqual', function () {
    $array = ['tags' => ['php'], 'name' => 'Nuno'];

    expect($array['tags'])->toContain('php');
    expect($array['name'])->toEqual('Nuno');
});

test('skips negated first assertions', function () {
    $array = ['name' => 'Nuno', 'email' => 'nuno@example.com'];

    expect($array['name'])->not->toEqual('Enuno');
    expect($array['email'])->toEqual('nuno@example.com');
});

test('skips negated following assertions', function () {
    $array = ['name' => 'Nuno', 'email' => 'nuno@example.com'];

    expect($array['name'])->toEqual('Nuno');
    expect($array['email'])->not->toEqual('other');
});

test('skips string offsets', function () {
    $word = 'pest';

    expect($word[0])->toEqual('p');
    expect($word[1])->toEqual('e');
});

test('skips whole array expectations', function () {
    $array = ['name' => 'Nuno'];

    expect($array)->toEqual(['name' => 'Nuno']);
    expect($array)->toEqual(['name' => 'Nuno']);
});

?>

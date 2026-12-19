<?php

beforeEach(function () {
    test()->user = User::factory()->create();
});

test('keeps a model unchanged', function () {
    $before = test()->user->refresh()->only(['name', 'email']);

    expect(test()->user->refresh()->only(['name', 'email']))->toBe($before);
    expect(test()->users->only([1, 2]))->toHaveCount(2);
    expect(test()->factory()->only(['name']))->toBe(['name' => 'Taylor']);
});

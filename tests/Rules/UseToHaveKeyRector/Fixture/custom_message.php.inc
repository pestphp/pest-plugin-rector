<?php

/** @var array<string, mixed> $data */
expect(array_key_exists('id', $data))->toBeTrue('missing id');
expect(array_key_exists('name', $data))->toBeFalse(message: makeMessage());
expect(array_key_exists('id', $data))->not->toBeTrue(message: 'unexpected id');
expect(array_key_exists('id', $data))->toBeTrue();
expect(array_key_exists('id', $data))->toBeTrue(...$arguments);
expect(array_key_exists('id', $data))->toBeTrue(reason: 'unknown argument');
expect(array_key_exists('id', $data))->toBeTrue('first', 'second');

-----
<?php

/** @var array<string, mixed> $data */
expect($data)->toHaveKey('id', message: 'missing id');
expect($data)->not->toHaveKey('name', message: makeMessage());
expect($data)->not->toHaveKey('id', message: 'unexpected id');
expect($data)->toHaveKey('id');
expect(array_key_exists('id', $data))->toBeTrue(...$arguments);
expect(array_key_exists('id', $data))->toBeTrue(reason: 'unknown argument');
expect(array_key_exists('id', $data))->toBeTrue('first', 'second');

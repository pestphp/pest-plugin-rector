<?php

expect('{"id":1}')->json()->toBeArray()->toHaveKey('id', 1);
expect('{"id":1}')->json()->toHaveKey('id', 1)->toBeArray();

expect(next($payloads))->json()->toHaveKey('id', 1);
expect(next($payloads))->toBeString();

expect(next($otherPayloads))->toBe('{"id":1}');
expect(next($otherPayloads))->json()->toBeArray();

-----
<?php

expect('{"id":1}')->json()->toBeArray()->toHaveKey('id', 1);
expect('{"id":1}')->json()->toHaveKey('id', 1)->toBeArray();

expect(next($payloads))->json()->toHaveKey('id', 1);
expect(next($payloads))->toBeString();

expect(next($otherPayloads))->toBe('{"id":1}');
expect(next($otherPayloads))->json()->toBeArray();

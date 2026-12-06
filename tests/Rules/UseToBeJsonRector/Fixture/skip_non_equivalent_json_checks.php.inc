<?php

/**
 * @var string $json
 */
expect(json_decode('null') !== null)->toBeTrue();
expect(json_decode($json) !== null)->toBeTrue();
expect(json_decode('{"id": 1}', true) !== null)->toBeTrue();
expect(json_decode('null') === null)->toBeFalse();

<?php

$a = [2, 1];
$b = [4, 3];

expect(sort($a))->toEqual(sort($b));
expect(sort($a))->toBe(sort($b));
expect($a)->toBe([1, 2]);
expect($b)->toBe([3, 4]);

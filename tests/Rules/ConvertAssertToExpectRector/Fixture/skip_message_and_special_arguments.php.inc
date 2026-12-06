<?php

$this->assertTrue($value, 'The feature must be enabled.');
$this->assertSame($expected, $actual, $message);
$this->assertEqualsWithDelta($expected, $actual, 0.01, $message);
$this->assertSame(actual: $actual, expected: $expected);
$this->assertTrue(...$arguments);
$this->assertSame($expected, ...$arguments);
$this->assertTrue(...);

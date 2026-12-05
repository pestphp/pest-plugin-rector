<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeHexadecimalRector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the hexadecimal validation conversion', function (): void {
    $rule = new UseToBeHexadecimalRector;

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts ctype_xdigit() checks to toBeHexadecimal() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

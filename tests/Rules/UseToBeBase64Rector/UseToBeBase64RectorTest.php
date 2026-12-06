<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeBase64Rector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the strict Base64 validation conversion', function (): void {
    $rule = new UseToBeBase64Rector;

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts strict Base64 round-trip checks to toBeBase64() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

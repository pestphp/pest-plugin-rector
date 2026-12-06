<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeMacAddressRector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the native MAC validation conversion', function (): void {
    $rule = new UseToBeMacAddressRector();

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts unflagged FILTER_VALIDATE_MAC checks to toBeMacAddress() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

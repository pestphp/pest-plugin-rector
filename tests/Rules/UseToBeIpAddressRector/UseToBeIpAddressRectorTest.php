<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeIpAddressRector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the native IP validation conversion', function (): void {
    $rule = new UseToBeIpAddressRector();

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts unflagged FILTER_VALIDATE_IP checks to toBeIpAddress() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

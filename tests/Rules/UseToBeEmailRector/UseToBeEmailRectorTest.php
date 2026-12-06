<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeEmailRector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the native email validation conversion', function (): void {
    $rule = new UseToBeEmailRector();

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts unflagged FILTER_VALIDATE_EMAIL checks to toBeEmail() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

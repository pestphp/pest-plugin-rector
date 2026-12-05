<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeUlidRector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the exact ULID regex conversion', function (): void {
    $rule = new UseToBeUlidRector();

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts exact ULID regex checks to toBeUlid() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeHostnameRector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the native hostname validation conversion', function (): void {
    $rule = new UseToBeHostnameRector();

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts FILTER_VALIDATE_DOMAIN hostname checks to toBeHostname() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

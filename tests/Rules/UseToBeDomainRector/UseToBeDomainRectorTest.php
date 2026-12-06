<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeDomainRector;
use Rector\Testing\Fixture\FixtureFileFinder;

beforeAll(function (): void {
    self::$configFilePath = __DIR__.'/config/configured_rule.php';
});

test('documents the exact hostname domain conversion', function (): void {
    $rule = new UseToBeDomainRector();

    expect($rule->getRuleDefinition()->getDescription())
        ->toBe('Converts exact hostname domain checks to toBeDomain() matcher');
});

test('fixtures', function (string $filePath): void {
    $this->doTestFile($filePath);
})->with(
    fn (): Iterator => FixtureFileFinder::yieldDirectory(__DIR__.'/Fixture')
);

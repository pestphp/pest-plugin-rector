<?php

declare(strict_types=1);

use PHPUnit\Framework\AssertionFailedError;

test('rewritten failing matchers retain the supplied message and evaluate it once', function (Closure $original, Closure $rewritten): void {
    foreach ([$original, $rewritten] as $assertion) {
        $evaluations = 0;
        $message = static function () use (&$evaluations): string {
            $evaluations++;

            return 'matcher-message-regression-8f31';
        };

        $failure = null;

        try {
            $assertion($message);
        } catch (AssertionFailedError $exception) {
            $failure = $exception;
        }

        expect($failure)->toBeInstanceOf(AssertionFailedError::class)
            ->and($failure?->getMessage())->toContain('matcher-message-regression-8f31')
            ->and($evaluations)->toBe(1);
    }
})->with([
    'array key' => [
        function (Closure $message): void {
            expect(array_key_exists('missing', []))->toBeTrue($message());
        },
        function (Closure $message): void {
            expect([])->toHaveKey('missing', message: $message());
        },
    ],
    'object property' => [
        function (Closure $message): void {
            expect(property_exists(new stdClass, 'missing'))->toBeTrue(message: $message());
        },
        function (Closure $message): void {
            expect(new stdClass)->toHaveProperty('missing', message: $message());
        },
    ],
    'membership' => [
        function (Closure $message): void {
            expect(in_array('missing', ['present', 'other'], true))->toBeTrue($message());
        },
        function (Closure $message): void {
            expect('missing')->toBeIn(['present', 'other'], $message());
        },
    ],
    'prefix' => [
        function (Closure $message): void {
            expect(str_starts_with('value', 'pre'))->toBeTrue($message());
        },
        function (Closure $message): void {
            expect('value')->toStartWith('pre', $message());
        },
    ],
    'suffix' => [
        function (Closure $message): void {
            expect(str_ends_with('value', 'end'))->toBeTrue(message: $message());
        },
        function (Closure $message): void {
            expect('value')->toEndWith('end', message: $message());
        },
    ],
    'list' => [
        function (Closure $message): void {
            expect(array_is_list(['key' => 'value']))->toBeTrue($message());
        },
        function (Closure $message): void {
            expect(['key' => 'value'])->toBeList($message());
        },
    ],
    'false assertion' => [
        function (Closure $message): void {
            expect(array_key_exists('present', ['present' => true]))->toBeFalse($message());
        },
        function (Closure $message): void {
            expect(['present' => true])->not->toHaveKey('present', message: $message());
        },
    ],
    'negated assertion' => [
        function (Closure $message): void {
            expect(array_key_exists('present', ['present' => true]))->not->toBeTrue(message: $message());
        },
        function (Closure $message): void {
            expect(['present' => true])->not->toHaveKey('present', message: $message());
        },
    ],
]);

test('passing original and rewritten matchers evaluate the message once', function (): void {
    foreach ([
        function (Closure $message): void {
            expect(array_is_list(['value']))->toBeTrue($message());
        },
        function (Closure $message): void {
            expect(['value'])->toBeList($message());
        },
    ] as $assertion) {
        $evaluations = 0;
        $message = static function () use (&$evaluations): string {
            $evaluations++;

            return 'matcher-message-regression-8f31';
        };

        $assertion($message);

        expect($evaluations)->toBe(1);
    }
});

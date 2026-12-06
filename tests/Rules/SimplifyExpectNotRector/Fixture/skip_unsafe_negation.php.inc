<?php

function assertEmptiness(ArrayObject $values, mixed $unknown): void
{
    expect(!$values)->toBeEmpty();
    expect(!$values)->not->toBeEmpty();
    expect(!$unknown)->toBeEmpty();
}

function assertChain(bool $condition, array $values): void
{
    expect(!$condition)->toBeTrue()->toBe(true);
    expect(!$values)->toBeEmpty()->toBeBool();

    $expectation = expect(!$condition)->toBeTrue();
    $expectation->toBe(true);
}

<?php

function checkChainedAssertions(): void
{
    $values = ['first' => '1', 'second' => 2];

    expect($values['first'])->toBeInt()->toEqual(1);
    expect($values['second'])->toEqual(2);
}

function checkEvaluationOrder(): void
{
    $values = ['first' => 1, 'second' => 2];

    expect($values['first'])->toEqual(0);
    expect($values['second'])->toEqual(array_pop($values));
}

function checkUnknownKeys(array $values): void
{
    expect($values['first'])->toEqual(null);
    expect($values['second'])->toEqual(null);
}

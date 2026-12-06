<?php

function checkLengths(string $text, array $arguments): void
{
    expect(strlen($text))->toBe(2);
    expect(mb_strlen($text, '8bit'))->toBe(2);
    expect(mb_strlen($text, encoding: 'UTF-8'))->toEqual(1);
    expect(mb_strlen(...$arguments))->toBe(2);
}

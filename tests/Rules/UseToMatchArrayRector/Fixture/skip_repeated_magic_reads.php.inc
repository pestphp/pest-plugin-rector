<?php

/**
 * @property array<string, int> $values
 */
final class MagicArray
{
    public function __get(string $name): array
    {
        return ['first' => 1, 'second' => 2];
    }
}

function checkMagicArray(MagicArray $source): void
{
    expect($source->values['first'])->toBe(1);
    expect($source->values['second'])->toBe(2);
}

final class OffsetArray implements ArrayAccess
{
    public function offsetExists(mixed $offset): bool
    {
        return true;
    }

    public function offsetGet(mixed $offset): array
    {
        return ['first' => 1, 'second' => 2];
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
    }

    public function offsetUnset(mixed $offset): void
    {
    }
}

function checkOffsetArray(OffsetArray $source): void
{
    expect($source['values']['first'])->toBe(1);
    expect($source['values']['second'])->toBe(2);
}

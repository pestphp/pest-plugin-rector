<?php

/**
 * @property object $subject
 */
final class MagicSubject
{
    private int $reads = 0;

    public function __get(string $name): object
    {
        return (object) ['first' => ++$this->reads, 'second' => $this->reads];
    }
}

final class HookedSubject
{
    private int $reads = 0;

    public object $subject {
        get => (object) ['first' => ++$this->reads, 'second' => $this->reads];
    }
}

function assertMagicSubject(MagicSubject $source): void
{
    expect($source->subject)->toHaveProperty('first', 1);
    expect($source->subject)->toHaveProperty('second', 2);
}

function assertHookedSubject(HookedSubject $source): void
{
    expect($source->subject)->toHaveProperty('first', 1);
    expect($source->subject)->toHaveProperty('second', 2);
}

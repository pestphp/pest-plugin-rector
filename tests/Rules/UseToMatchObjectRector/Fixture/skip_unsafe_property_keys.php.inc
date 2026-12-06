<?php

/** @var object $user */
expect($user)->toHaveProperty('name', 'wrong');
expect($user)->toHaveProperty('name', 'right');

function assertConfiguredProperty(object $user, string $property): void
{
    expect($user)->toHaveProperty('name', 'wrong');
    expect($user)->toHaveProperty($property, 'right');
}

function assertNumericProperty(object $user): void
{
    expect($user)->toHaveProperty('42', 'answer');
    expect($user)->toHaveProperty('name', 'right');
}

function assertWithMessage(object $user): void
{
    expect($user)->toHaveProperty('name', message: 'Missing name');
    expect($user)->toHaveProperty('email', 'nuno@example.com');
}

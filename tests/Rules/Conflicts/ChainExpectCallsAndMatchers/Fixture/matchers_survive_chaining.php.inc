<?php

final class ChainedUser
{
    public int $id = 1;

    public DateTimeInterface $created_at;
}

test('user', function () {
    $user = new ChainedUser();
    $name = 'Nuno...';
    $roles = ['admin', 'editor', 'owner'];

    expect(mb_strlen($name))->toBe(7);
    expect(count($roles))->toBe(3);
    expect(in_array('admin', $roles))->toBeTrue();
    expect($user->id > 0)->toBeTrue();
    expect($user->created_at instanceof DateTimeInterface)->toBeTrue();
});

?>
-----
<?php

final class ChainedUser
{
    public int $id = 1;

    public DateTimeInterface $created_at;
}

test('user', function () {
    $user = new ChainedUser();
    $name = 'Nuno...';
    $roles = ['admin', 'editor', 'owner'];

    expect($name)->toHaveLength(7)
        ->and($roles)->toHaveCount(3)
        ->and(in_array('admin', $roles))->toBeTrue()
        ->and($user->id > 0)->toBeTrue()
        ->and($user->created_at instanceof DateTimeInterface)->toBeTrue();
});

?>

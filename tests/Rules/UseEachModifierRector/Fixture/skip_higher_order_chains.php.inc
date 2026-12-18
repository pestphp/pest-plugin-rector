<?php

test('skips loops that reach into each item', function () {
    foreach ($users as $user) {
        expect($user)
            ->roles->first()->toBe('admin')
            ->name->toBeString();
    }

    foreach ($orders as $order) {
        expect($order)->total()->toBeGreaterThan(0);
    }
});

?>

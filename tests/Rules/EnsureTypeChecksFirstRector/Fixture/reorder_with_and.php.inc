<?php

expect($postA)->toBe($postB)->toBeInstanceOf(Post::class)
    ->and($userA)->toBe($userB)->toBeInstanceOf(User::class)
    ->and($commentA)->toBe($commentB)->toBeInstanceOf(Comment::class);

-----
<?php

expect($postA)->toBe($postB)->toBeInstanceOf(Post::class)
    ->and($userA)->toBe($userB)->toBeInstanceOf(User::class)
    ->and($commentA)->toBe($commentB)->toBeInstanceOf(Comment::class);

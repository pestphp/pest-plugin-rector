<?php

expect($a === $b)->not->toBeTrue();
expect($a !== $b)->not->toBeTrue('a equals b');

?>
-----
<?php

expect($a)->not->toBe($b);
expect($a)->toBe($b, 'a equals b');

?>

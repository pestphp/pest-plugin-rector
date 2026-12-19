<?php

expect($items[0])->not->toBeNull();
expect($items[1])->name->not->toBe('b');

?>
-----
<?php

expect($items)->sequence(fn($e) => $e->not->toBeNull(), fn($e) => $e->name->not->toBe('b'));

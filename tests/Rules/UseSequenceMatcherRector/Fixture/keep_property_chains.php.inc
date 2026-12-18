<?php

expect($activities[0])->category->toBe('orders')->causer_id->toBe($user->id);
expect($activities[1])->category->toBe('orders')->causer_id->toBe($user->id);

?>
-----
<?php

expect($activities)->sequence(fn($e) => $e->category->toBe('orders')->causer_id->toBe($user->id), fn($e) => $e->category->toBe('orders')->causer_id->toBe($user->id));

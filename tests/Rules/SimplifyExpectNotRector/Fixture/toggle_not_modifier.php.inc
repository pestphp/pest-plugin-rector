<?php

$array = [];

expect(!$array)->toBeEmpty();
expect(!$array)->not->toBeEmpty();

?>
-----
<?php

$array = [];

expect($array)->not->toBeEmpty();
expect($array)->toBeEmpty();

?>

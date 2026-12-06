<?php

expect(json_decode('{}') !== null)->not->toBeTrue();
expect(json_decode('{"id": 1}') === null)->not->toBeFalse();
expect(json_decode('[]') !== null)->not->toBeFalse();

?>
-----
<?php

expect('{}')->not->toBeJson();
expect('{"id": 1}')->not->toBeJson();
expect('[]')->toBeJson();

?>

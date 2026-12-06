<?php

expect(json_decode('{"id": 1}') !== null)->toBeTrue();
expect(json_decode('[1, 2]') === null)->toBeFalse();
expect(json_decode('{}') !== null)->toBeFalse();

?>
-----
<?php

expect('{"id": 1}')->toBeJson();
expect('[1, 2]')->toBeJson();
expect('{}')->not->toBeJson();

?>

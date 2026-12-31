<?php

/** @var string $path */
expect(is_file($path))->toBeTrue('not a file');
expect(is_file($path))->toBeFalse(message: makeMessage());
expect(is_file($path))->toBeTrue();

-----
<?php

/** @var string $path */
expect($path)->toBeFile('not a file');
expect($path)->not->toBeFile(message: makeMessage());
expect($path)->toBeFile();

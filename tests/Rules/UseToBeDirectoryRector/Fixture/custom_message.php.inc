<?php

/** @var string $path */
expect(is_dir($path))->toBeTrue('not a directory');
expect(is_dir($path))->toBeFalse(message: makeMessage());
expect(is_dir($path))->toBeTrue();

-----
<?php

/** @var string $path */
expect($path)->toBeDirectory('not a directory');
expect($path)->not->toBeDirectory(message: makeMessage());
expect($path)->toBeDirectory();

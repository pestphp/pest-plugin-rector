<?php

/** @var string $path */
expect(is_readable($path))->toBeTrue('not readable');
expect(is_writable($path))->toBeFalse(message: makeMessage());
expect(is_writeable($path))->not->toBeTrue('not writable');
expect(is_readable($path))->toBeTrue(...$arguments);
expect(is_readable($path))->toBeTrue();
expect(is_writable($path))->toBeTrue();

-----
<?php

/** @var string $path */
expect(is_readable($path))->toBeTrue('not readable');
expect(is_writable($path))->toBeFalse(message: makeMessage());
expect(is_writeable($path))->not->toBeTrue('not writable');
expect(is_readable($path))->toBeTrue(...$arguments);
expect($path)->toBeReadable();
expect($path)->toBeWritable();

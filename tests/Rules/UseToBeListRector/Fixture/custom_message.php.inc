<?php

/** @var array<mixed> $values */
expect(array_is_list($values))->toBeTrue('not a list');
expect(array_is_list($values))->toBeFalse(message: makeMessage());
expect(array_is_list($values))->toBeTrue();

-----
<?php

/** @var array<mixed> $values */
expect($values)->toBeList('not a list');
expect($values)->not->toBeList(message: makeMessage());
expect($values)->toBeList();

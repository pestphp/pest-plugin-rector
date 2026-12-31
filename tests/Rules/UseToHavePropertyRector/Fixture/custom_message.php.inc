<?php

/** @var object $object */
expect(property_exists($object, 'name'))->toBeTrue('missing name');
expect(property_exists($object, 'name'))->toBeFalse(message: makeMessage());
expect(property_exists($object, 'name'))->toBeTrue();

-----
<?php

/** @var object $object */
expect($object)->toHaveProperty('name', message: 'missing name');
expect($object)->not->toHaveProperty('name', message: makeMessage());
expect($object)->toHaveProperty('name');

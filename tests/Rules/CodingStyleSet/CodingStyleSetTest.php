<?php

declare(strict_types=1);

use Pest\Rector\Set\PestSetList;

beforeAll(function (): void {
    self::$configFilePath = PestSetList::CODING_STYLE;
});

test('the coding style set leaves lifecycle hook cadence for review', function (): void {
    $this->doTestFile(__DIR__.'/Fixture/leave_describe_hooks.php.inc');
});

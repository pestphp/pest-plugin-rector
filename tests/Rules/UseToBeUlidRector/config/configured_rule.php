<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeUlidRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(UseToBeUlidRector::class);
};

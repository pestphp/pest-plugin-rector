<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeEmailRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(UseToBeEmailRector::class);
};
